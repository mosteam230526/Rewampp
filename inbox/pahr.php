<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Pahr extends CI_Controller {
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
          $this->load->model('inbox/nns_details',"",true);
          $this->load->model('inbox/maintainace_model',"",true);
          $this->load->model('inbox/pahr_model',"",true);
          $this->load->library('utilities');
          $this->load->library('form_validation');
          $this->load->library('navigationmenu');
          $this->load->model('inbox/header_model');
//         if (!$this->session->userdata('is_admin_login')) {
//            redirect('admin/home');
//        }
    }

    public function index() {


        $data['title']="HR Tracker";
        $data['empcode']=$this->session->userdata("user_id");
        $data['employeedetails']=$this->employeedetails->getEmployeeName($this->session->userdata("user_id"));
        $data['navigationmenu']=$this->navigationmenu->navigationTabs();
       $titleData['title']="Request";

        $arr['page'] = 'Maintainace';

        $user_id=$this->session->userdata("user_id");
       //$user_id=900234;
        $qry ="SELECT `slno`,`ntry_date`, `empcode`, `complaint_main_type`, `complaint_type`,`complaint_type`,
    `description` FROM `pahr_complaint_details` WHERE `hod`='".$user_id."' and `hod_aprl_sts`='0' and `delete1`=0" ;
       $maindata = $this->db->query($qry)->result_array();

        //print_r($maindata);
        //exit;
     $arr['records']=@count($maindata);

$approve_status='';
$main_data='';
$i=1;
                    foreach($maindata as $key => $val){


          $disbled='';
          $approve_status='<input type="radio" value="1" title="Approve" onClick="getReasonBox('.$i.',1)" name="approve'.$i.'" '.$disbled.'>
                    <input type="radio" value="2" title="Reject" onClick="getReasonBox('.$i.',2)" name="approve'.$i.'" '.$disbled.'>
                    <br><textarea id="hod_remarks'.$i.'" class="textareawidth"  name="hod_remarks'.$i.'" ></textarea>';


                $main_data.='<tr>
                      <input type="hidden" name="records" value="'.$arr['records'].'" style="width:20px" readonly >
                     <input type="hidden" name="ack'.$i.'" value="'.$val['slno'].'" style="width:20px" readonly >
                     <input type="hidden" name="com_sub_type'.$i.'" value="'.$val['complaint_type'].'" style="width:20px" readonly >
                      <td>'.$val['slno'].'</td>
                      <td>'.$val['ntry_date'].'</td><td>'.$this->employeedetails->getName($val['empcode']).'</td>
                      <td>'.$this->getComplaintName($val['complaint_main_type']).'</td>
                      <td>'.$this->getSubComplaintName($val['complaint_type']).'</td>
                      <td><textarea class="fontcolor_div" readonly onfocus="textareaAdjust(this)">'.$val['description'].'</textarea></td>
                     <td>'.$approve_status.'</td>

                  </tr>';

           $i++;
                    }


   $arr['main_list']=$main_data;


        $this->load->view('header',$data);
        $this->load->view('title',$titleData);
        $this->load->view('inbox/pahrview',$arr);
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
//echo $records;
        $approve_status=$this->input->post('approve'.$i);
        $hod_remarks=$this->input->post('hod_remarks'.$i);
        $com_sub_type=$this->input->post('com_sub_type'.$i);
         if($approve_status==1){
                $hodcomment=$hod_remarks;
                $status=1;$pahr_sts=10;
            }else{
                $hodcomment=$hod_remarks;
                $status=2;$pahr_sts=0;
            }
            
            $query=mysql_query("select `expirydays` from `pahr_sub_complaint_type` where `id`='".$com_sub_type."'");
        $row=mysql_fetch_row($query);
        $dat=strtotime("+".$row[0]." day",strtotime(date('Y-m-d')));
        $date=date('Y-m-d',$dat);
        $holi_qry=mysql_query("select * from `yeasr_master` where `date` between '".date('Y-m-d')."' and '".$date."'
               and (`hci`='1' or `hci`='3' or `dws`='MOFF') and `loc` LIKE 'MSFA'");
        $holidays=mysql_num_rows($holi_qry);
        $now_cnt=$row[0]+$holidays+1;
        $date_final=strtotime("+".$now_cnt." day",strtotime(date('Y-m-d')));
       // return date('d-m-Y',$date_final);
        
            $expirydate=date('Y-m-d',$date_final);

//echo $pahr_sts;
         $array=array(
                    'hod_aprl_sts'=>$approve_status,
                    'hod_ntry_date'=>date('Y-m-d'),
                    'hod_comment'=>$hodcomment,
                    'pahr_sts'=>$pahr_sts,
                    'status'=>$status,
                    'expiry_date'=>$expirydate
                );

            $ack=$this->input->post('ack'.$i);
//echo $records;
         //  print_r($array);
          // echo $ack;
//echo $i;
         $this->pahr_model->setApprove($array,$ack,$this->input->post('approve'.$i));

             $qry="select * from `pahr_complaint_details` where `slno`=".$ack;
             $maindata = $this->db->query($qry)->result_array();
            foreach($maindata as $get_row);
//print_r($get_row['slno']);
//exit;

            $from=$this->employeedetails->getMailId($user_id);

         if(base_url()=="http://192.168.0.27/rewamp/"){
                
                 if($approve_status==1){
                $subject="PnA Request - ".$ack." Accepted";
                $bodyadd="<tr><td bgcolor='#8FBC8F'>Status</td><td bgcolor='#E9967A'>Accepted</td></tr>";
                $to=$this->getGroupMailId($get_row['complaint_main_type']);
                $cc=$this->employeedetails->getMailId($get_row['empcode']);
            }else{
                $subject="PnA Request - ".$ack." Rejected";
                $bodyadd="<tr><td bgcolor='#8FBC8F'>Status</td><td bgcolor='#E9967A'><b>Rejected:</b>".$hodcomment."</td></tr>";
                $to=$this->employeedetails->getMailId($get_row['empcode']);
                $cc='';
            }
            $to=$this->employeedetails->getMailId(903916);
            $cc='';
            $bcc='';

         }else{
          if($approve_status==1){
                $subject="PnA Request - ".$ack." Accepted";
                $bodyadd="<tr><td bgcolor='#8FBC8F'>Status</td><td bgcolor='#E9967A'>Accepted</td></tr>";
                $to=$this->getGroupMailId($get_row['complaint_main_type']);
                $cc=$this->employeedetails->getMailId($get_row['empcode']);
            }else{
                $subject="PnA Request - ".$ack." Rejected";
                $bodyadd="<tr><td bgcolor='#8FBC8F'>Status</td><td bgcolor='#E9967A'><b>Rejected:</b>".$hodcomment."</td></tr>";
                $to=$this->employeedetails->getMailId($get_row['empcode']);
                $cc='';
            }
         }

 $bcc='';
  //$bcc=$this->employeedetails->getMailId(904456);

            //$bcc='gangabhavanib@medhaindia.com';
           
            $body='';
            $body.='<html><body bgcolor="#CDCD9C" >';
            $body.='<i>Dear Associate</i><br /></br>';
            //$body.='&nbsp;&nbsp;&nbsp;&nbsp;Leave applied details<br>';
            $body.='<table style="border:#00F solid 1px;">
                <tr bgcolor="#8F965F">
                <td align="center"><b>Associate Code</b></td>
                <td align="center"><b>Name</b></td>
                <td align="center"><b>Designation</b></td>
                <td align="center"><b>Department</b></td>
                <td align="center"><b>Complaint Description</b></td>
                <td align="center"><b>Complaint Type</b></td>
                <td align="center"><b>Complaint Sub Type</b></td>
               
                <!--<td>&nbsp;</td>-->
                </tr>';
            $body.='<tr bgcolor="#EDEDDE">
                <td align="center">'.$get_row['empcode'].'</td>
                    <td align="center">'.$this->employeedetails->getName($get_row['empcode']).'</td>
                        <td align="center">'.$this->employeedetails->getDesignation($get_row['empcode']).'</td>
                            <td align="center">'.$this->employeedetails->getDept($get_row['empcode']).'</td>
                                <td align="center">'.$get_row['description'].'</td>
                            <td align="center">'.$this->getComplaintName($get_row['complaint_main_type']).'</td>
                                <td align="center">'.$this->getSubComplaintName($get_row['complaint_type']).'</td>
                                    '.$bodyadd.'</tr>';
            $body.="</table><br>
                 The request you have raised is assigned to ".$this->employeedetails->getName($get_row['pahr_assign_to'])
                ." ";

            $body.='<br><br>Regards,<br>';
            $body.='<em>'.$this->employeedetails->getName($user_id).'</em>';
            $body.='</body></html>';
            $mailArray=array('from'=>$from,
                'to'=>$to,'cc'=>$cc,'bcc'=>$bcc,'subject'=>$subject,
                'body'=>$body);
          // print_r($mailArray);
          $this->utilities->sendingmail($mailArray);
           unset($to,$cc,$bcc,$subject,$body);

          
     }
 redirect('inbox/pahr/index');

    }
 function getComplaintName($complaint_id)
    {

         $complaint_main_type=$this->utilities->getConditionData(array('table'=>'pahr_main_complaint_type',
                'field'=>'complaint_main_type','required_field'=>'complaint_main_type'
   ,'condition'=>' and `main_id`="'.$complaint_id.'" '));
	return $complaint_main_type;
    }
     function getSubComplaintName($id)
    {

         $SubComplaintName=$this->utilities->getConditionData(array('table'=>'pahr_sub_complaint_type',
                'field'=>'complaint_type','required_field'=>'complaint_type'
   ,'condition'=>' and `id`="'.$id.'" '));
	return $SubComplaintName;
    }

     function getPahrStatus($id)
    {

         $pahr_sts=$this->utilities->getConditionData(array('table'=>'pahr_sts_master',
                'field'=>'pahr_sts','required_field'=>'pahr_sts'
   ,'condition'=>' and `id`="'.$id.'" '));
	return $pahr_sts;
    }
     function getGroupMailId($id)
    {

          $groupmail=$this->utilities->getConditionData(array('table'=>'pahr_main_complaint_type',
                'field'=>'group_mail_id','required_field'=>'group_mail_id'
   ,'condition'=>' and `main_id`="'.$id.'" '));
	return $groupmail;

        
    }
    
    

}

?>
