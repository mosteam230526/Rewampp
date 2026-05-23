<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Edp extends CI_Controller {
/**
 * ark Admin Panel for Codeigniter
 * Author: Abhishek R. Kaushik
 * downloaded from http://devzone.co.in
 *
 */
    public function __construct() {
        parent::__construct();

          $this->load->model('employeedetails',"",true);
          $this->load->model('inbox/leavedetails',"",true);
          $this->load->library('form_validation');
          $this->load->library('utilities');

          // $this->load->model('leavedetails');
          $this->load->library('navigationmenu');
          $this->load->model('inbox/header_model');
          if(!$this->session->userdata("user_id")){
            redirect(base_url());
        }
//         if (!$this->session->userdata('is_admin_login')) {
//            redirect('admin/home');
//        }
    }

    public function index() {

        $data['title']="HR";
        $data['empcode']=$this->session->userdata("user_id");
        $data['employeedetails']=$this->employeedetails->getEmployeeName($this->session->userdata("user_id"));
        $data['navigationmenu']=$this->navigationmenu->navigationTabs();
        $titleData['title']="EDP";

        $arr['page'] = 'cms';
        $work_condq=" and modules=1 and '".date("Y-m-d")."'  between start_date and end_date and responsible=".$this->session->userdata("user_id");

        $leave_works=$this->leavedetails->getAllHod("leave_workflow_access",$work_condq);
        if(count($leave_works)){
            foreach ($leave_works as $leave_work) {
                # code...
            }
            $work_cond=" or approved_by=".$leave_work->empcode; 

        }
        else
        {
            $leave_work=0;
            $work_cond=""; 
        }

        $user_id=$this->session->userdata("user_id");
      

        $array['approved_by']=$user_id;
        $condi=" and (approved_by='".$array['approved_by']."' ".$work_cond.")";
	$order=" order by `ack` ASC";
        
        $qry ="Select * from user_leave_apply_ack where  `empcode`<>'0'  and (`approve_status`='0' or `approve_status`='5')".$condi.$order; // select data from db
        
        //$qry ="Select * from user_leave_apply_ack `empcode`=904456 and `approved_by`=901109 ";

        $arr['user_leave'] = $this->db->query($qry)->result_array();
         $arr['records']=@count($arr['user_leave']);

         $this->load->view('header',$data);
         $this->load->view('title',$titleData);
        $this->load->view('inbox/edpManageCMS',$arr);
        $this->load->view('footer');

    }

     function setApprove()
    {

         //print_r($_POST);
         //exit;

        $records=$this->input->post('records');
         $user_id=$this->session->userdata("user_id");

        $approve_status='';
        for($i=1;$i<=$records;$i++)
        {
            $this->input->post('approve'.$i);
            $approve_status=$this->input->post('approve'.$i);
            if($approve_status==1||$approve_status==2||$approve_status==4){
                $array=array(
                    'approve_status'=>$approve_status,
                    'approve_date'=>date('Y-m-d'),
                    'approve_time'=>date('H:i:s'),
                    'reject_reason'=>$this->input->post('reject_reason'.$i)
                );
            }else{
                $array=array(
                    'approve_status'=>$approve_status,
                    'approve_cancel_timestamp'=>date('Y-m-d H:i:s'),
                    'approve_cancel_reason'=>$this->input->post('reject_reason'.$i)
                    );
            }
            $ack=$this->input->post('ack'.$i);
            $this->leavedetails->setApprove($array,$ack,$this->input->post('approve'.$i));

            $leave_req=$this->input->post('leave_req'.$i);
            $days=$this->leavedetails->getLeaveAppliedDays(array('ack'=>$ack));
            $datesofack=@explode(":",$this->leavedetails->getAppliedDate(array('ack'=>$ack)));
            $status='';
            $cc='';

            if($this->input->post('approve'.$i)==1){
                $status='Approved';
                $remarks='';
                $this->leavedetails->setUpdateAppliedLeaves(array('empcode'=>$this->leavedetails->getAppliedAssociate(array('ack'=>$ack)),'ack'=>$ack));
            }else if($this->input->post('approve'.$i)==2){
                $status='Rejected';
                $remarks=$this->input->post('reject_reason'.$i);
            }else if($this->input->post('approve'.$i)==4){
                $status='Cancelled';
                $remarks=$this->input->post('reject_reason'.$i);
            } else if($this->input->post('approve'.$i)==6){
                $time_admin=$this->leavedetails->getTimeAdmin($this->employeedetails->getLocationCode($leave_req));
                $status='Cancellation Approved';
                $remarks=$this->input->post('reject_reason'.$i);
                $cc=$this->employeedetails->getMailId($time_admin);
            } else if($this->input->post('approve'.$i)==7){
                $status='Cancellation Rejected';
                $remarks=$this->input->post('reject_reason'.$i);
            }
            $from=$this->employeedetails->getMailId($user_id);

            if(base_url()=="http://192.168.132.27/rewamp/"){
                $to=$this->employeedetails->getMailId(904456);
            }else{
                $to=$this->employeedetails->getMailId($leave_req);
            }
            $bcc='';
            //$bcc='gangabhavanib@medhaindia.com';
            $subject='';
            $subject='SAMAYAM:Leave '.$status.'-'.$ack;
            $body='';
            $body.='<html><body bgcolor="#CDCD9C" >';
            $body.='<i>Dear Associate</i><br /></br>';
            //$body.='&nbsp;&nbsp;&nbsp;&nbsp;Leave applied details<br>';
            $body.='<table style="border:#00F solid 1px;">
                <tr bgcolor="#8F965F">
                <td align="center"><b>Associate Code</b></td>
                <td align="center"><b>Name</b></td>
                <td align="center"><b>Designation</b></td>
                <td align="center"><b>Start Date</b></td>
                <td align="center"><b>End Date</b></td>
                <td align="center"><b>No.of Day(s)</b></td>
                <td align="center"><b>Status</b></td>
                <td align="center"><b>Reason</b></td>
                <!--<td>&nbsp;</td>-->
                </tr>';
            $body.='<tr bgcolor="#EDEDDE">
                <td align="center">'.$leave_req.'</td>
                    <td align="center">'.$this->employeedetails->getName($leave_req).'</td>
                        <td align="center">'.$this->employeedetails->getDesignation($leave_req).'</td>
                            <td align="center">'.@$datesofack[0].'</td>
                                <td align="center">'.@$datesofack[1].'</td>
                            <td align="center">'.$days.'</td>
                                <td align="center">'.$status.'</td>
                                    <td>'.@$remarks.'</td>
                                        </tr>';
            $body.='</table>';
            //$click=base_url()."index.php/leave/getApprovalList/session";
            //$body.='<br><br>Please <a href="'.$click.'">Click</a> for your approval';
            $body.='<br><br>Regards,<br>';
            $body.='<em>'.$this->employeedetails->getName($user_id).'</em>';
            $body.='</body></html>';
            $mailArray=array('from'=>$from,
                'to'=>$to,'cc'=>$cc,'bcc'=>$bcc,'subject'=>$subject,
                'body'=>$body);
            if($this->input->post('approve'.$i)==1||$this->input->post('approve'.$i)==2||$this->input->post('approve'.$i)==4||$this->input->post('approve'.$i)==6||$this->input->post('approve'.$i)==7){
                $currentTime =date('h:i A', time());
$startTime = "10:05 AM";
$endTime = "10:30 AM";

if((strtotime($currentTime) >= strtotime($startTime)) && (strtotime($currentTime) <= strtotime($endTime)) ){
//   echo $currentTime;

                
}else{
    $this->utilities->sendingmail($mailArray);
}
//exit;
            }
            unset($to,$cc,$bcc,$subject,$body);
        }
     redirect('inbox/edp/index');
    }

    public function getApprovalOD_PermissionList()
    {

        $arr['page'] = 'cms';
        $work_condq=" and modules=1 and '".date("Y-m-d")."'  between start_date and end_date and responsible=".$this->session->userdata("user_id");

        $leave_works=$this->leavedetails->getAllHod("leave_workflow_access",$work_condq);
        if(count($leave_works)){
            foreach ($leave_works as $leave_work) {
                # code...
            }
            $work_cond=" or approved_by=".$leave_work->empcode; 

        }
        else
        {
            $leave_work=0;
            $work_cond=""; 
        }
       $data['title']="HR";
       $data['empcode']=$this->session->userdata("user_id");
       $data['employeedetails']=$this->employeedetails->getEmployeeName($this->session->userdata("user_id"));
       $data['navigationmenu']=$this->navigationmenu->navigationTabs();
       $user_id=$this->session->userdata("user_id");
       $titleData['title']="EDP";
        $table='';
        $tableDays='';
        $tableMonthly='';
        $tableYearly='';

        $approvalListArray=$this->leavedetails->getApprovalOD_PermissionList(array('approved_by'=>$user_id,'work_cond'=>$work_cond));

        $i=1;
                $tableDaysSubHist='';
		$startDates='';
		$endDates='';
		$daysSubDisplay='';
		$leave_type='';
		$reason='';
		$approve_status='';
                $history="";


        foreach($approvalListArray as $approvalListData)
        {
            $approve_status='<input type="radio" value="1" title="Approve" onClick="getReasonBox('.$i.',1)" name="approve'.$i.'">
                <input type="radio" value="2" title="Reject" onClick="getReasonBox('.$i.',2)" name="approve'.$i.'">
                   <input type="radio" value="3" title="Cancell" onClick="getReasonBox('.$i.',3)" name="approve'.$i.'">
                       <br><textarea id="reject_reason'.$i.'" class="textareawidth" name="reject_reason'.$i.'" ></textarea>';

            $history='<table border="1" style="position:absolute;background-color:#A9A9A9;font-size:12px;" >
                          <tr><th>Designation</th><th>Start Date</th><th>Start Time</th>
                          <th>End Date</th><th>End Time</th><th>Day Type</th></tr>
                          <tr>  <td>'.$this->employeedetails->getDesignation($approvalListData->empcode).'</td>
                                <td>'.$this->utilities->getDateFormat($approvalListData->start_date,"-","-").'</td>
                                <td>'.$approvalListData->start_time.'</td>
                                <td>'.$this->utilities->getDateFormat($approvalListData->end_date,"-","-").'</td>
                                <td>'.$approvalListData->end_time.'</td>
                                <!--	<td>'.$approvalListData->hours.'</td>-->
                                <td>'.$approvalListData->day_type.'</td>
                           </tr></table>';



            $table.='<tr>
                <td align="center" valign="middle">'.$approvalListData->ack.'<input type="hidden" name="ack'.$i.'" value="'.$approvalListData->ack.'" readonly="readonly" style="width:30px"><br>
                    <a href="#demo4" id="histroy_view'.$i.'" onmouseover="history('.$i.')" onmouseout="mouseouthistory('.$i.')" ><i>View</i></a><div class="histroy" id="histroy'.$i.'" >'.$history.'</div></td>
                <td align="center" valign="middle">
                <input type="hidden" name="leave_req'.$i.'" value="'.$approvalListData->empcode.'" readonly="readonly" style="width:30px">'.$approvalListData->empcode.'
                </td>
                <td>'.$this->employeedetails->getName($approvalListData->empcode).'</td>
              
                <td>'.$approvalListData->type.'
                <input type="hidden" readonly="readonly" value="'.$approvalListData->type.'" name="type'.$i.'" id="type'.$i.'">
                </td>
                <td>'.$approvalListData->visit_place.'</td>
                <td><textarea class="fontcolor_div" readonly onfocus="textareaAdjust(this)">'.$approvalListData->purpose.'</textarea></td>
                <td>'.$approve_status.'
                <span id="reject_display'.$i.'" style="display:none">
                <br>
                <textarea cols="30" style="height:30px;" name="reject_reason'.$i.'" id="reject_reason'.$i.'" ></textarea>
                </span>
                &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                </td>
             
                </tr>';

            

            $tableDays='';
            $tableMonthly='';
            $tableYearly='';
            $startDates='';
            $endDates='';
            $daysSubDisplay='';
            $leave_type='';
            $reason='';

            $i++;
        }
        unset($tableDays,$tableDaysSubHist,$startDates);
        $table.="</table>";

        $arr['approvalList']=$table;

        //$print_r($nav_tools['approvalList']);

        $arr['records']=@count($approvalListArray);

         
         $this->load->view('header',$data);
         $this->load->view('title',$titleData);
        $this->load->view('inbox/leave_od_view',$arr);
        $this->load->view('footer');

}
function setApproveOD_Permission(){

      $records=$this->input->post('records');
       $user_id=$this->session->userdata("user_id");
        $approve_status='';
        for($i=1;$i<=$records;$i++)
        {
            $this->input->post('approve'.$i);
        $approve_status=$this->input->post('approve'.$i);

            $array=array(
                'approve_status'=>$approve_status,
                'approve_date'=>date('Y-m-d'),
				'approve_time'=>date('H:i:s'),
                'approve_time'=>date('H:i:s'),
                'reject_reason'=>$this->input->post('reject_reason'.$i)
                );

            //print_r($array);

            $ack=$this->input->post('ack'.$i);
            if($this->input->post('approve'.$i)!=''){
         $this->leavedetails->setApproveOD_Permission($array,$ack,$this->input->post('approve'.$i));

         $leave_req=$this->input->post('leave_req'.$i);

           
            $status='';

            if($this->input->post('approve'.$i)==1){
                $status='Approved';
               $remarks=$this->input->post('reject_reason'.$i);
            }else if($this->input->post('approve'.$i)==2){
                $status='Rejected';
                $remarks=$this->input->post('reject_reason'.$i);
            }else if($this->input->post('approve'.$i)==3){
                $status='Cancelled';
                $remarks=$this->input->post('reject_reason'.$i);
            }
            $from=$this->employeedetails->getMailId($user_id);

            if(base_url()=="http://192.168.132.27/rewamp/"){
		$to=$this->employeedetails->getMailId(904456);
            }else{
                $to=$this->employeedetails->getMailId($leave_req);
            }

            $start_date=$this->leavedetails->getConditionData(array('table'=>'user_leave_od_permission_ntry',
                'field'=>'start_date','required_field'=>'start_date'
                ,'condition'=>' and `ack`="'.$ack.'" '));
            $start_time=$this->leavedetails->getConditionData(array('table'=>'user_leave_od_permission_ntry',
                'field'=>'start_time','required_field'=>'start_time'
                ,'condition'=>' and `ack`="'.$ack.'" '));

            $end_date=$this->leavedetails->getConditionData(array('table'=>'user_leave_od_permission_ntry',
                'field'=>'end_date','required_field'=>'end_date'
   ,'condition'=>' and `ack`="'.$ack.'" '));
   $end_time=$this->leavedetails->getConditionData(array('table'=>'user_leave_od_permission_ntry',
                'field'=>'end_time','required_field'=>'end_time'
   ,'condition'=>' and `ack`="'.$ack.'" '));
    $hours=$this->leavedetails->getConditionData(array('table'=>'user_leave_od_permission_ntry',
                'field'=>'hours','required_field'=>'hours'
   ,'condition'=>' and `ack`="'.$ack.'" '));
   $day_type=$this->leavedetails->getConditionData(array('table'=>'user_leave_od_permission_ntry',
                'field'=>'day_type','required_field'=>'day_type'
   ,'condition'=>' and `ack`="'.$ack.'" '));

   $type=$this->leavedetails->getConditionData(array('table'=>'user_leave_od_permission_ntry',
                'field'=>'type','required_field'=>'type'
   ,'condition'=>' and `ack`="'.$ack.'" '));
    $visit_place=$this->leavedetails->getConditionData(array('table'=>'user_leave_od_permission_ntry',
                'field'=>'visit_place','required_field'=>'visit_place'
   ,'condition'=>' and `ack`="'.$ack.'" '));
    $purpose=$this->leavedetails->getConditionData(array('table'=>'user_leave_od_permission_ntry',
                'field'=>'purpose','required_field'=>'purpose'
   ,'condition'=>' and `ack`="'.$ack.'" '));

			$type=$this->input->post('type'.$i);
            $cc='';
			$bcc='';
            //$bcc='gangabhavanib@medhaindia.com';
            $subject='';
            $subject='SAMAYAM:'.$type." ".$status.'-'.$ack;
            $body='';
            $body.='<html><body bgcolor="#CDCD9C" >';
            $body.='<i>Dear Associate</i><br /></br>';
            //$body.='&nbsp;&nbsp;&nbsp;&nbsp;Leave applied details<br>';
            $body.='<table style="border:#00F solid 1px;">
                <tr bgcolor="#8F965F">
                <td align="center"><b>Associate Code</b></td>
                <td align="center"><b>Name</b></td>
                <td align="center"><b>Designation</b></td>
                <td align="center"><b>Start Date</b></td>
				<td align="center"><b>Start Time</b></td>
				<td align="center"><b>End Date</b></td>
				<td align="center"><b>End Time</b></td>
				<td align="center"><b>Hours</b></td>
				<td align="center"><b>Day Type</b></td>
				<td align="center"><b>Type</b></td>
				<td align="center"><b>Visiting Place</b></td>
				<td align="center"><b>Purpose</b></td>
                <td align="center"><b>Status</b></td>
                <td align="center"><b>Reason</b></td>
                <!--<td>&nbsp;</td>-->
                </tr>';
            $body.='<tr bgcolor="#EDEDDE">
                <td align="center">'.$leave_req.'</td>
                    <td align="center">'.$this->employeedetails->getName($leave_req).'</td>
 <td align="center">'.$this->employeedetails->getDesignation($leave_req).'</td>
  <td align="center">'.$start_date.'</td>
    <td align="center">'.$start_time.'</td>
	  <td align="center">'.$end_date.'</td>
	    <td align="center">'.$end_time.'</td>
		  <td align="center">'.$hours.'</td>
		    <td align="center">'.$day_type.'</td>
			  <td align="center">'.$type.'</td>
			    <td align="center">'.$visit_place.'</td>
				  <td align="center">'.$purpose.'</td>
                    <td align="center">'.$status.'</td>
                                    <td>'.@$remarks.'</td>
                                        </tr>';
            $body.='</table>';
            //$click=base_url()."index.php/leave/getApprovalList/session";
            //$body.='<br><br>Please <a href="'.$click.'">Click</a> for your approval';
            $body.='<br><br>Regards,<br>';
            $body.='<em>'.$this->employeedetails->getName($user_id).'</em>';
            $body.='</body></html>';
            //echo $body;
            $mailArray=array('from'=>$from,
                'to'=>$to,'cc'=>$cc,'bcc'=>$bcc,'subject'=>$subject,
                'body'=>$body);

            //print_r($mailArray);


            if($this->input->post('approve'.$i)==1||$this->input->post('approve'.$i)==2||$this->input->post('approve'.$i)==3){
                $this->utilities->sendingmail($mailArray);
            }
            unset($to,$cc,$bcc,$subject,$body);

            }

        }

           redirect('inbox/edp/getApprovalOD_PermissionList');
}
// function getApprovalOD_PermissionList2()
//     {

//         // $arr['page'] = 'cms';
//         // $work_condq=" and modules=1 and '".date("Y-m-d")."'  between start_date and end_date and responsible=".$this->session->userdata("user_id");
//         // // echo $this->db->last_query();exit;

//         // $leave_works=$this->leavedetails->getAllHod("leave_workflow_access",$work_condq);
//         // // echo $this->db->last_query();exit;
//         // if(count($leave_works)){
//         //     foreach ($leave_works as $leave_work) {
//         //         # code...
//         //     }
//         //     $work_cond=" or approved_by=".$leave_work->empcode; 

//         // }
//         // else
//         // {
//         //     $leave_work=0;
//         //     $work_cond=""; 
//         // }
//        $data['title']="HR";
//        $data['empcode']=$this->session->userdata("user_id");
//        $data['employeedetails']=$this->employeedetails->getEmployeeName($this->session->userdata("user_id"));
//        $data['navigationmenu']=$this->navigationmenu->navigationTabs();
//        $user_id=$this->session->userdata("user_id");
//        $titleData['title']="EDP";
//         $table='';
//         $tableDays='';
//         $tableMonthly='';
//         $tableYearly='';

//         $approvalListArray=$this->leavedetails->getApprovalOD_PermissionList2(array('approved_by'=>$user_id));
//         // echo $this->db->last_query();exit;

//         $i=1;
//                 $tableDaysSubHist='';
// 		$startDates='';
// 		$endDates='';
// 		$daysSubDisplay='';
// 		$leave_type='';
// 		$reason='';
// 		$approve_status='';
//                 $history="";


//         foreach($approvalListArray as $approvalListData)
//         {
//             // print_r($approvalListData);exit;
//             $approve_status='<input type="radio" value="1" title="Approve" onClick="getReasonBox('.$i.',1)" name="approve'.$i.'">
//                 <input type="radio" value="2" title="Reject" onClick="getReasonBox('.$i.',2)" name="approve'.$i.'">
//                    <input type="radio" value="3" title="Cancell" onClick="getReasonBox('.$i.',3)" name="approve'.$i.'">
//                        <br><textarea id="reject_reason'.$i.'" class="textareawidth" name="reject_reason'.$i.'" ></textarea>';

//             $history='<table border="1" style="position:absolute;background-color:#A9A9A9;font-size:12px;" >
//                           <tr><th>Designation</th><th>Start Date</th>
//                           <th>End Date</th><th>Day Type</th></tr>
//                           <tr>  <td>'.$this->employeedetails->getDesignation($approvalListData->session_id).'</td>
//                                 <td>'.$this->utilities->getDateFormat($approvalListData->start_date,"-","-").'</td>
                             
//                                 <td>'.$this->utilities->getDateFormat($approvalListData->end_date,"-","-").'</td>
                              
                               
//                                 <td>'.$approvalListData->day_type.'</td>
//                            </tr></table>';

//             // $purpose=$this->leavedetails->getSingleData()
//             $odtype="";
//             if($approvalListData->od_type=="L"){
//                 $odtype='Local';
//             }
//             else{
//                 $odtype=' Non-Local';
//             }
//             $table.='<tr>
//                 <td align="center" valign="middle">'.$approvalListData->request_id.'<input type="hidden" name="ack'.$i.'" value="'.$approvalListData->request_id.'" readonly="readonly" style="width:30px"><br>
//                     <a href="#demo4" id="histroy_view'.$i.'" onmouseover="history('.$i.')" onmouseout="mouseouthistory('.$i.')" ><i>View</i></a><div class="histroy" id="histroy'.$i.'" >'.$history.'</div></td>
//                 <td align="center" valign="middle">
//                 <input type="hidden" name="leave_req'.$i.'" value="'.$approvalListData->session_id.'" readonly="readonly" style="width:30px">'.$approvalListData->session_id.'
//                 </td>
//                 <td>'.$this->employeedetails->getName($approvalListData->session_id).'</td>
              
//                 <td>'.$odtype.'
//                 <input type="hidden" readonly="readonly" value="'.$approvalListData->type.'" name="type'.$i.'" id="type'.$i.'">
//                 </td>
//                 <td>'.$approvalListData->visit_place.'</td>
//                 <td><textarea class="fontcolor_div" readonly onfocus="textareaAdjust(this)">'.$approvalListData->reason.'</textarea></td>
//                 <td>'.$approve_status.'
//                 <span id="reject_display'.$i.'" style="display:none">
//                 <br>
//                 <textarea cols="30" style="height:30px;" name="reject_reason'.$i.'" id="reject_reason'.$i.'" ></textarea>
//                 </span>
//                 &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
//                 &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
//                 </td>
             
//                 </tr>';

            

//             $tableDays='';
//             $tableMonthly='';
//             $tableYearly='';
//             $startDates='';
//             $endDates='';
//             $daysSubDisplay='';
//             $leave_type='';
//             $reason='';

//             $i++;
//         }
//         unset($tableDays,$tableDaysSubHist,$startDates);
//         $table.="</table>";

//         $arr['approvalList']=$table;

//         //$print_r($nav_tools['approvalList']);

//         $arr['records']=@count($approvalListArray);

         
//          $this->load->view('header',$data);
//          $this->load->view('title',$titleData);
//         $this->load->view('inbox/leave_od_view2',$arr);
//         $this->load->view('footer');

// }
function getApprovalOD_PermissionList2()
{
    $current_time = date('H:i');
    /* ---------------- Page & User Data ---------------- */
    // if (!($current_time >= '10:00' && $current_time < '11:00')) {
    $data['title']="HR";
       $data['empcode']=$this->session->userdata("user_id");
       $data['employeedetails']=$this->employeedetails->getEmployeeName($this->session->userdata("user_id"));
       $data['navigationmenu']=$this->navigationmenu->navigationTabs();
       $user_id=$this->session->userdata("user_id");
       $titleData['title']="EDP";
    if (!($current_time >= '10:00' && $current_time < '11:00')) {
   
        $table='';
        $tableDays='';
        $tableMonthly='';
        $tableYearly='';

            /* ---------------- Fetch Main Approval Data ---------------- */
            $approvalListArray = $this->leavedetails
                ->getApprovalOD_PermissionList2(['approved_by' => $user_id]);

            
            $i = 1;
            

            /* ---------------- Loop Main Records ---------------- */
            foreach ($approvalListArray as $approvalListData) {

                /* -------- Reset Sub Table Values -------- */
                $startDates = '';
                $endDates = '';
                $daysSubDisplay = '';
                $od_type = '';
                $visit_place = '';
                $odtype="";
                $day_type="";
                $reason="";


                /* -------- Fetch Sub (History) Data -------- */
                $daysHistory = $this->leavedetails
                    ->getApprovalListHistoryValues2([
                        'request_id' => $approvalListData->request_id,
                        'session_id' => $approvalListData->empcode
                    ]);

                foreach ($daysHistory as $daysHistoryData) {

                    $startDates .= $this->utilities
                        ->getDateFormat($daysHistoryData->start_date, "-", "-") . '<br>';

                    $endDates .= $this->utilities
                        ->getDateFormat($daysHistoryData->end_date, "-", "-") . '<br>';

                    $daysSubDisplay .= $daysHistoryData->days . '<br>';

                    // $od_type .= substr($daysHistoryData->od_type, 2, 2) . '<br>';
                    $day_type .= $daysHistoryData->day_type . '<br>';
                    $reason = $daysHistoryData->reason;


                    $visit_place .= $daysHistoryData->visit_place . '<br>';
                    if($daysHistoryData->od_type==='L'){
                        $type="Local";
                    }
                    else{
                        $type="Non-Local";
                    }
                    $od_type .= $type . '<br>';
                    // $od_type .= ($daysHistoryData->od_type === "L") ? "Local" : "Non-Local".'<br>';
                }

                /* -------- OD Type -------- */
            
                // $odtype = ($approvalListData->od_type === "L") ? "Local" : "Non-Local";

                /* -------- Approval Radio Buttons -------- */
                // $reason = $approvalListData->reason ?? '-';
                $approve_status = '
                    <input type="radio" value="1" title="Approve"
                        onclick="getReasonBox('.$i.',1)" name="approve'.$i.'"> 
                    <input type="radio" value="2" title="Reject"
                        onclick="getReasonBox('.$i.',2)" name="approve'.$i.'"> 
                    <input type="radio" value="3" title="Cancel"
                        onclick="getReasonBox('.$i.',3)" name="approve'.$i.'">
                    <br>
                    <textarea id="reject_reason'.$i.'" 
                        class="textareawidth" name="reject_reason'.$i.'"></textarea>
                ';

                /* -------- Build Table Row -------- */
                $table .= '
                <tr>
                    <td align="center">
                        '.$approvalListData->request_id.'
                        <input type="hidden" name="ack'.$i.'" 
                            value="'.$approvalListData->request_id.'">
                        
                    </td>

                    <td align="center">
                        '.$approvalListData->empcode.'
                        <input type="hidden" name="leave_req'.$i.'" 
                            value="'.$approvalListData->empcode.'">
                    </td>

                    <td>'.$this->employeedetails
                        ->getName($approvalListData->empcode).'</td>
                    <td>'.$this->employeedetails
                        ->getDesignation($approvalListData->empcode).'</</td>
                    <td>'.$startDates.'</td>
                    <td>'.$endDates.'</td>
                    <td>'.$day_type.'</td>

                    <td>'.$od_type.'</td>

                    <td>'.$visit_place.'</td>

                    <td>
                        <textarea readonly class="fontcolor_div"
                            onfocus="textareaAdjust(this)">
                            '.$reason.'
                        </textarea>
                    </td>

                    <td>'.$approve_status.'</td>
                </tr>';

                $i++;
            }
            unset($tableDays,$tableDaysSubHist,$startDates);
                $table.="</table>";

            /* ---------------- Send to View ---------------- */
            $arr['approvalList'] = $table;
            $arr['records'] = count($approvalListArray);

            $this->load->view('header', $data);
            $this->load->view('title', $titleData);
            $this->load->view('inbox/leave_od_view2', $arr);
            $this->load->view('footer');
    }
    else{
         $this->load->view('header', $data);
            $this->load->view('title', $titleData);
            $this->load->view('inbox/leave_apply_10_11', $data);
            $this->load->view('footer');
    //    echo "Please apply/approve for leave after 11 AM. It is currently under process.";
    }
}

// function setApproveOD_Permission2(){

//       $records=$this->input->post('records');
//     //   echo $records;exit;
//        $user_id=$this->session->userdata("user_id");
//         $approve_status='';
//         for($i=1;$i<=$records;$i++)
//         {
//             $this->input->post('approve'.$i);
//         $approve_status=$this->input->post('approve'.$i);

//             $array=array(
//                 'approve_status'=>$approve_status,
//                 'approve_date'=>date('Y-m-d'),
//                 'reason'=>$this->input->post('reject_reason'.$i)
//                 );
      
//             $ack=$this->input->post('ack'.$i);

//         if($this->input->post('approve'.$i)!=''){
//             if($this->input->post('approve'.$i)==1){
//                 $cond=" and `request_id`='".$ack."' ";
//                 $data=$this->leavedetails->getFullData('leave_api_sub',$cond);

//                 $method = "POST";
//                 $postFields1 = array();
              
//                     for ($i = 0; $i < count($data); $i++) {
//                         $postFields1=[];
//                         // print_r($data[$i]);exit;
//                         $sapreqappl_date = $this->sapreqdate_func($data[$i]->apply_date);
//                         $sapreqstart_date = $this->sapreqdate_func($data[$i]->start_date);
//                         $sapreqend_date = $this->sapreqdate_func($data[$i]->end_date);
//                         $sapreqapprvl_date = $this->sapreqdate_func(date('Y-m-d'));
//                         $days = $data[$i]->days;
//                         if ($data[$i]->days == 0.5) {
//                             $days = $data[$i]->day_type;
//                         }
//                         // $alpha_ack = $this->getConstAckforSAP($data[$i]->sub_id);
//                         // $this->leavedetails->updateData('user_leave_apply', array('ack_inid' => $userleav[$i]->ack_inid), array('cont_sap_ack' => $alpha_ack));
//                         $postFields1[] = array(
//                             'ack' => $data[$i]->sub_id,
//                             'empcode' => $data[$i]->session_id,
//                             'apply_date'=>$sapreqappl_date,
//                             'days'=>$days,
//                             'start_date'=>$sapreqstart_date,
//                             'end_date'=>$sapreqend_date,
//                             'purpos'=>$data[$i]->reason,
//                             'od_type'=>$data[$i]->od_type,
//                             'day_type'=>$data[$i]->day_type,
//                             'approved_by' => $user_id,
//                             'approved_date' => $sapreqapprvl_date,
//                             'ind' => 'OD',
//                             'mode' => 'I'
//                         );
//                         $postFields = json_encode(@$postFields1);
//                         // print_r($postFields);exit;
//                         $ch = curl_init();
//                         // curl_setopt($ch, CURLOPT_URL, "http://192.168.132.23:8000/sap/bc/zmos2saplupdate?sap-client=900");
//                         curl_setopt($ch, CURLOPT_URL, "http://192.168.128.30:8000/sap/bc/zleavemos2sap?sap-client=900");
//                         curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
//                         if ($method == "POST") {
//                             curl_setopt($ch, CURLOPT_POST, 1);
//                             curl_setopt($ch, CURLOPT_POSTFIELDS, $postFields);
//                         } else {
//                             curl_setopt($ch, CURLOPT_HTTPGET, TRUE);
//                         }
//                         $response = curl_exec($ch);
//                         // print_r($response);exit;
//                         $decodeddata = json_decode($response, true);
//                         // print_r($decodeddata);exit;

//                         if (!empty($decodeddata)) {
//                             for ($jsn = 0; $jsn < count($decodeddata); $jsn++) {
//                                 if ($decodeddata[$jsn]['MSG'] == 'Update') {
//                                     $data = array('sap_no' => $decodeddata[$jsn]['SAP_ACK'],'approve_staus'=>$this->input->post('approve'.$i));   //print_r($data);
//                                     $this->leavedetails->updateData('leave_api_sub', array('session_id' => $decodeddata[$jsn]['EMPCODE'],'sub_id' => $decodeddata[$jsn]['ACK']), $data);
//                                     // echo $this->db->last_query();exit;
//                                     $this->leavedetails->updateData('leave_api',array('request_id'=>$data->request_id),array('approve_status' => $this->input->post('approve'.$i), 'approve_date' => date('Y-m-d'),'approve_time' => date('H:i:s')));
//                                     $status = 'Approval';
//                                 } else if ($decodeddata[$jsn]['MSG'] == 'Error') {
//                                     $array = array(
//                                         'approve_status' => '6',
//                                         // 'cancel_timestamp' => date('Y-m-d H:i:s'),
//                                         'reason' => ' Self Canceled Approved'
//                                     );
//                                     $this->leavedetails->setApprove3($array, $ack, '6');
//                                     $status = 'Cancelled';
//                                 }
//                             }
//                         }
//                         else {
//                             $this->session->set_flashdata('error', 'Please approve after some time as SAP has a connection problem');
//                             //echo '<script> alert("Please approve after some time as SAP has a connection problem"); </script>';
//                         }
//                     }
                   
//             }
//             else{
//                  $this->leavedetails->setApproveOD_Permission2($array,$ack,$this->input->post('approve'.$i));
//             }

//             $leave_req=$this->input->post('leave_req'.$i);

            
//                 $status='';

//                 if($this->input->post('approve'.$i)==1){
//                     $status='Approved';
//                 $remarks=$this->input->post('reject_reason'.$i);
//                 }else if($this->input->post('approve'.$i)==2){
//                     $status='Rejected';
//                     $remarks=$this->input->post('reject_reason'.$i);
//                 }else if($this->input->post('approve'.$i)==3){
//                     $status='Cancelled';
//                     $remarks=$this->input->post('reject_reason'.$i);
//                 }
//                 $from=$this->employeedetails->getMailId($user_id);

//                 if(base_url()=="http://192.168.132.27/rewamp/"){
//             $to=$this->employeedetails->getMailId(904456);
//                 }else{
//                     $to=$this->employeedetails->getMailId($leave_req);
//                 }

//                 $cond=" and `request_id`='".$ack."' ";
//                 $leaveData=$this->leavedetails->getFullData('leave_api_sub',$cond);
//                 $mainData=$this->leavedetails->getFullData('leave_api',$cond);

//                 $type=$this->input->post('type'.$i);
//                 $cc='';
//                 $bcc='swapnag@medha.com';
                
//                 $subject='';
//                 // $subject='SAMAYAM:'.$type." ".$status.'-'.$ack;
//                 $body='';
//               $body  = '<html><body bgcolor="#CDCD9C">';
//                 $body .= '<i>Dear Associate</i><br /><br />';

//                $body  = '<html><body bgcolor="#CDCD9C">';
//                 $body .= '<i>Dear Associate</i><br><br>';
//                 $body .= '<b>Associate Details</b><br><br>';
//                 $body .= '<table cellpadding="5" cellspacing="0" 
//                         style="border:1px solid #000;border-collapse:collapse;margin-bottom:20px;">
//                     <tr bgcolor="#8F965F">
//                         <td style="border:1px solid #000;" align="center"><b>Associate Code</b></td>
//                         <td style="border:1px solid #000;" align="center"><b>Name</b></td>
//                         <td style="border:1px solid #000;" align="center"><b>Designation</b></td>
//                     </tr>
//                     <tr bgcolor="#EDEDDE">
//                         <td style="border:1px solid #000;" align="center">'.$leave_req.'</td>
//                         <td style="border:1px solid #000;" align="center">'.$this->employeedetails->getName($leave_req).'</td>
//                         <td style="border:1px solid #000;" align="center">'.$this->employeedetails->getDesignation($leave_req).'</td>
//                     </tr>
//                 </table>';
//                 $body .= '<b>OD Details</b><br><br>';
//                 $body .= '<table cellpadding="5" cellspacing="0" 
//                         style="border:1px solid #000;border-collapse:collapse;">
//                     <tr bgcolor="#8F965F">
//                         <td style="border:1px solid #000;" align="center"><b>Start Date</b></td>
//                         <td style="border:1px solid #000;" align="center"><b>End Date</b></td>
//                         <td style="border:1px solid #000;" align="center"><b>Day Type</b></td>
//                         <td style="border:1px solid #000;" align="center"><b>Type</b></td>
//                         <td style="border:1px solid #000;" align="center"><b>Visiting Place</b></td>
//                         <td style="border:1px solid #000;" align="center"><b>Purpose</b></td>
//                         <td style="border:1px solid #000;" align="center"><b>Status</b></td>
//                         <td style="border:1px solid #000;" align="center"><b>Reason</b></td>
//                     </tr>';

//                 foreach ($leaveData as $row) {
//                     if($row->approve_status==1){
//                             $status="Approved";
//                         }
//                         else{
//                             $status="Rejected";
//                         }
//                     $body .= '<tr bgcolor="#EDEDDE">
//                         <td style="border:1px solid #000;" align="center">'.$row->start_date.'</td>
//                         <td style="border:1px solid #000;" align="center">'.$row->end_date.'</td>
//                         <td style="border:1px solid #000;" align="center">'.$row->day_type.'</td>
//                         <td style="border:1px solid #000;" align="center">'.$row->od_type.'</td>
//                         <td style="border:1px solid #000;" align="center">'.$row->visit_place.'</td>
//                         <td style="border:1px solid #000;" align="center">'.$row->reason.'</td>
//                         <td style="border:1px solid #000;" align="center">'.$status.'</td>
//                         <td style="border:1px solid #000;" align="center">'.$remarks.'</td>
//                     </tr>';
//                 }

//                 $body .= '</table>';



//                 $body.='<br><br>Regards,<br>';
//                 $body.='<em>'.$this->employeedetails->getName($user_id).'</em>';
//                 $body.='</body></html>';
//                 $mailArray=array('from'=>$from,
//                     'to'=>$to,'cc'=>$cc,'bcc'=>$bcc,'subject'=>$subject,
//                     'body'=>$body);

//                 // if($this->input->post('approve'.$i)==1||$this->input->post('approve'.$i)==2||$this->input->post('approve'.$i)==3){
//                 //     $this->utilities->sendingmail($mailArray);
//                 // }
//                 if($mainData->approve_status!=0){
//                         if($mainData->approve_status==1){
//                             $status="Approve";
//                         }
//                         else{
//                             $status="Rejected";
//                         }
//                       $subject='SAMAYAM:'.$type." ".$status.'-'.$ack;
//                     $this->utilities->sendingmail($mailArray);
//                 }
//                 unset($to,$cc,$bcc,$subject,$body);
//             }

//         }

//            redirect('inbox/edp/getApprovalOD_PermissionList2');
// }
function setApproveOD_Permission2()
    {
        $records = $this->input->post('records');
        $user_id = $this->session->userdata("user_id");
        for ($i = 1; $i <= $records; $i++) {
            $approve_status = $this->input->post('approve' . $i);
            if ($approve_status != '') {
                if ($approve_status == 1 || $approve_status == 2) {    //only 1,2,6    remove 4,5,
                    $array = array(
                        'approve_status' => $approve_status,
                        'approve_date' => date('Y-m-d'),
                        'approve_time' => date('H:i:s'),
                        // 'reject_reason' => $this->input->post('reject_reason' . $i)
                        'reason' => $this->input->post('reject_reason' . $i)
                    );
                } else {
                    $array = array(
                        'approve_status' => $approve_status,
                        // 'approve_cancel_timestamp' => date('Y-m-d H:i:s'),
                        // 'approve_cancel_reason' => $this->input->post('reject_reason' . $i)
                        'reason' => $this->input->post('reject_reason' . $i),
                        
                    );
                }
                $ack = $this->input->post('ack' . $i);
                $leave_req = $this->input->post('leave_req' . $i);
                // echo $leave_req;exit;
                $cc = '';
                $status = '';
                if ($approve_status == 1) {
                    //$json_sapcheck=$this->leave_apprv_check_api($ack,$leave_req,$user_id,date('Y-m-d'));
                    $jsnargarray = array(
                        'ack' => $ack,
                        'empcode' => $leave_req,
                        'approved_by' => $user_id,
                        'approved_date' => date('Y-m-d'),
                        'ind' => 'OD',
                        'mode' => 'I'
                    );
                    // print_r($jsnargarray);exit;
                    $json_sapcheck = $this->leave_apprv_check_api2($jsnargarray);
                    // print_r($json_sapcheck);exit;
                    if (!empty($json_sapcheck)) {
                        for ($jsn = 0; $jsn < count($json_sapcheck); $jsn++) {
                            if ($json_sapcheck[$jsn]['MSG'] == 'Update') {
                                //echo $jsn."__".$json_sapcheck[$jsn]['SAP_ACK']."<br>";
                                $data = array('sap_no' => $json_sapcheck[$jsn]['SAP_ACK']);   //print_r($data);
                                $this->leavedetails->updateData('leave_api_sub', array('session_id' => $json_sapcheck[$jsn]['EMPCODE'],'sub_id' => $json_sapcheck[$jsn]['ACK']), $data);
                                // echo $this->db->last_query();exit;
                                $this->leavedetails->setApprove2($array, $ack, $this->input->post('approve' . $i));
                                $status = 'Approved';
                                $remarks = '';
                            } else if ($json_sapcheck[$jsn]['MSG'] == 'Error') {
                                $this->session->set_flashdata('error', 'Please approve after some time as SAP has a connection problem');
                                //echo '<script> alert("Please approve after some time as SAP has a connection problem"); </script>';
                            }
                        }

                    } else {
                        $this->session->set_flashdata('error', 'Please approve after some time as SAP has a connection problem');
                        //echo '<script> alert("Please approve after some time as SAP has a connection problem"); </script>';
                    }
                } else if ($approve_status == 2) {
                    $status = 'Rejected';
                    $remarks = $this->input->post('reject_reason' . $i);
                    $this->leavedetails->setApprove2($array, $ack, $this->input->post('approve' . $i));
                } else if ($approve_status == 6) {
                    $status = 'Cancellation Approved';
                    $remarks = $this->input->post('reject_reason' . $i);
                    $this->leavedetails->setApprove2($array, $ack, $this->input->post('approve' . $i));
                    $time_admin = $this->leavedetails->getTimeAdmin($this->employeedetails->getLocationCode($leave_req));
                    $cc = $this->employeedetails->getMailId($time_admin);
                }


                $days = $this->leavedetails->getLeaveAppliedDays2(array('request_id' => $ack));
                // echo $this->db->last_query();exit;
                $datesofack = @explode(":", $this->leavedetails->getAppliedDate2(array('request_id' => $ack)));


                $from = $this->employeedetails->getMailId($user_id);
                $to = $this->employeedetails->getMailId($leave_req);
                $bcc = $this->employeedetails->getMailId(913973);
                $subject = '';
                $subject = 'SAMAYAM:OD ' . $status . '-' . $ack;
                $body = '';
                $body .= '<html><body bgcolor="#CDCD9C" >';
                $body .= '<i>Dear Associate</i><br /></br>';
                $body .= '<table style="border:#00F solid 1px;">
                            <tr bgcolor="#8F965F">
                            <td align="center"><b>Associate Code</b></td>
                            <td align="center"><b>Name</b></td>
                            <td align="center"><b>Designation</b></td>
                            <td align="center"><b>Start Date</b></td>
                            <td align="center"><b>End Date</b></td>
                            <td align="center"><b>No.of Day(s)</b></td>
                            <td align="center"><b>Status</b></td>
                            <td align="center"><b>Reason</b></td>
                            <!--<td>&nbsp;</td>-->
                            </tr>';
                $body .= '<tr bgcolor="#EDEDDE">
                            <td align="center">' . $leave_req . '</td>
                            <td align="center">' . $this->employeedetails->getName($leave_req) . '</td>
                            <td align="center">' . $this->employeedetails->getDesignation($leave_req) . '</td>
                            <td align="center">' . @$datesofack[0] . '</td>
                            <td align="center">' . @$datesofack[1] . '</td>
                            <td align="center">' . $days . '</td>
                            <td align="center">' . $status . '</td>
                            <td>' . @$remarks . '</td>
                        </tr>';
                $body .= '</table>';
                $body .= '<br><br>Regards,<br>';
                $body .= '<em>' . $this->employeedetails->getName($user_id) . '</em>';
                $body .= '</body></html>';
                $mailArray = array('from' => $from, 'to' => $to, 'cc' => $cc, 'bcc' => $bcc, 'subject' => $subject, 'body' => $body);
                if ($status != "" && ($this->input->post('approve' . $i) == 1 || $this->input->post('approve' . $i) == 2 || $this->input->post('approve' . $i) == 6)) {
                    $currentTime = date('h:i A', time());
                    $startTime = "10:05 AM";
                    $endTime = "10:30 AM";

                    if ((strtotime($currentTime) >= strtotime($startTime)) && (strtotime($currentTime) <= strtotime($endTime))) {
                        // echo $currentTime;             
                    } else {
                        $this->utilities->sendingmail($mailArray);
                    }
                }
                unset($to, $cc, $bcc, $subject, $body);

            }
        }
        redirect('inbox/edp/getApprovalOD_PermissionList2');
    }

     function leave_apprv_check_api2($jsnargarray)
    {
        // print_r($jsnargarray);exit;
        //function leave_apprv_check_api($ack,$empcode,$approved_by,$approved_date){  
        //$ack='472929',$empcode='903916',$approved_by='901109',$approved_date='2024-09-27'
        $ack = $jsnargarray['ack'];
        $empcode = $jsnargarray['empcode'];
        $approved_by = $jsnargarray['approved_by'];
        $approved_date = $jsnargarray['approved_date'];
        $ind = $jsnargarray['ind'];
        $mode = $jsnargarray['mode'];

        $method = "POST";
        $postFields1 = array();
        // $userleav = $this->leavedetails->getArrayTable('user_leave_apply', ' and `ack`="' . $ack . '" and `empcode`="' . $empcode . '"');
        $userleav = $this->leavedetails->getArrayTable('leave_api_sub', ' and `request_id`="' . $ack . '" and `session_id`="' . $empcode . '"');
        // echo $this->db->last_query();exit;
        for ($i = 0; $i < count($userleav); $i++) {
            $sapreqappl_date = $this->sapreqdate_func($userleav[$i]->apply_date);
            $sapreqstart_date = $this->sapreqdate_func($userleav[$i]->start_date);
            $sapreqend_date = $this->sapreqdate_func($userleav[$i]->end_date);
            $sapreqapprvl_date = $this->sapreqdate_func($approved_date);
            $days = $userleav[$i]->days;
            if ($userleav[$i]->days == 0.5) {
                $days = $userleav[$i]->day_type;
            }
            // $alpha_ack = $this->getConstAckforSAP($userleav[$i]->sub_id);
            // $this->leavedetails->updateData('user_leave_apply', array('ack_inid' => $userleav[$i]->ack_inid), array('cont_sap_ack' => $alpha_ack));
            $postFields1[] = array(
                'ind' => $ind,
                'mode' => $mode,
                'ack' => $userleav[$i]->sub_id,
                'empcode' => $empcode,
                'apply_date' => $sapreqappl_date,
                'days' => $days,
                'start_date' => $sapreqstart_date,
                'end_date' => $sapreqend_date,
                'reason' => $userleav[$i]->reason,
                'od_type' => $userleav[$i]->od_type,
                'approved_by' => $approved_by,
                'approved_date' => $sapreqapprvl_date,
                'sap_no' => $userleav[$i]->sap_no
            );
            // print_r($postFields1);exit;
            //array_push($postFields1,$postFields);
        }
        $postFields = json_encode(@$postFields1);
        // print_r($postFields);exit;
        $ch = curl_init();
        // curl_setopt($ch, CURLOPT_URL, "http://192.168.132.23:8000/sap/bc/zmos2saplupdate?sap-client=900");
        curl_setopt($ch, CURLOPT_URL, "http://192.168.128.30:8000/sap/bc/zleavemos2sap?sap-client=900");
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        if ($method == "POST") {
            curl_setopt($ch, CURLOPT_POST, 1);
            curl_setopt($ch, CURLOPT_POSTFIELDS, $postFields);
        } else {
            curl_setopt($ch, CURLOPT_HTTPGET, TRUE);
        }
        $response = curl_exec($ch);
        $decodeddata = json_decode($response, true);
        return $decodeddata;

    }
         function sapreqdate_func($date)
    {
        $sapgendt = substr($date, 0, 4) . substr($date, 5, 2) . substr($date, 8, 2);
        return $sapgendt;
    }

}
