<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Nns extends CI_Controller {
/**
 * ark Admin Panel for Codeigniter
 * Author: Abhishek R. Kaushik
 * downloaded from http://devzone.co.in
 *
 */
    public function __construct() {
        parent::__construct();

          $this->load->model('employeedetails',"",true);
          $this->load->model('leavedetails',"",true);
          $this->load->model('inbox/nns_details',"",true);
          $this->load->library('utilities');
          $this->load->library('form_validation');
          $this->load->library('navigationmenu');
          $this->load->model('inbox/header_model');
          if($this->session->userdata("user_id")==''){
            redirect(base_url());
        }
    }

    public function index() {
        $data['title']="Inbox";
        $data['empcode']=$this->session->userdata("user_id");
        $data['employeedetails']=$this->employeedetails->getEmployeeName($this->session->userdata("user_id"));
        $data['navigationmenu']=$this->navigationmenu->navigationTabs();
        $arr['page'] = 'cms';
        $titleData['title']="NNS";

        $user_id=$this->session->userdata("user_id");
        $role=$this->employeedetails->getAssRole($user_id);

        ///added on 10-6-2021
         if( $role=='GL' ||  $role=='HEAD' || $role=='DR' || $role=='HOD'){
            $array['approved_by']=$user_id;
            $condi=" and hod_code='".$array['approved_by']."'";
            $order=" order by `slno` ASC";
            //Select * from nns_usr_ntry where `slno`<>'0' and ((`hod_dcsn`='0' and `hod_date`='0000-00-00' and `hod_code`='900234') or (`sts`='7' and `edbd_code`='900234' )) and `rqstd_dt`>'2021-09-01'; 
            //$qry ="Select * from nns_usr_ntry where  `slno`<>'0' and  `hod_dcsn`='0' and `sts_up`!='6' ".$condi." or (`sts`='7'  and `edbd_code`=".$user_id." )".$order; // select data from db
            $qry ="Select * from nns_usr_ntry where `slno`<>'0' and ((`hod_dcsn`='0' and `hod_date`='0000-00-00' and `hod_code`='".$user_id."') or (`sts`='7' and `edbd_code`='".$user_id."' )) and `rqstd_dt`>'2021-09-01'"; 

         }
         ///added on 10-6-2021

        if($role!='TM'&& $role!='TL' && $role!='GL'){
         
            $array['approved_by']=$user_id;
            $condi=" and hod_code='".$array['approved_by']."'";
            $order=" order by `slno` ASC";
            //Select * from nns_usr_ntry where `slno`<>'0' and ((`hod_dcsn`='0' and `hod_date`='0000-00-00' and `hod_code`='900234') or (`sts`='7' and `edbd_code`='900234' )) and `rqstd_dt`>'2021-09-01'; 
            //$qry ="Select * from nns_usr_ntry where  `slno`<>'0' and  `hod_dcsn`='0' and `sts_up`!='6' ".$condi." or (`sts`='7'  and `edbd_code`=".$user_id." )".$order; // select data from db
            $qry ="Select * from nns_usr_ntry where `slno`<>'0' and ((`hod_dcsn`='0' and `hod_date`='0000-00-00' and `hod_code`='".$user_id."') or (`sts`='7' and `edbd_code`='".$user_id."' )) and `rqstd_dt`>'2021-09-01'"; 
        }

        if($role=='MD'){
            $qry ="SELECT * FROM `nns_usr_ntry` WHERE `delete1`='0' and `sts`='7' and ((`pb_sub_type`<>'153' and `hod_code`<>'0' and  `edbd_code`='".$user_id."') or (`hod_dcsn`='0' and `hod_date`='0000-00-00' and `hod_code`='".$user_id."'))"; 
        }
        $arr['nns_data'] = $this->db->query($qry)->result_array();
        $arr['records']=@count($arr['nns_data']);

        $this->load->view('header',$data);
         $this->load->view('title',$titleData);
         $this->load->view('inbox/nnsManageCMS',$arr);
         $this->load->view('footer');
    }

     function setApprove()
    {
        $records=$this->input->post('records');
        $user_id=$this->session->userdata("user_id");
        $role=$this->employeedetails->getAssRole($user_id);
        if($role=='GL' ||  $role=='HEAD' || $role=='DR' || $role=='HOD'){
            $approve_status='';
            for($i=1;$i<=$records;$i++)
            {
                $approve_status=$this->input->post('approve'.$i);
                $ack=$this->input->post('ack'.$i);
                $hod_remarks=$this->input->post('hod_remarks'.$i);

             $qry="SELECT *  FROM `nns_usr_ntry` WHERE `slno` ='".$ack."'";
             $data=$this->db->query($qry)->result_array();
              foreach($data as $getUser);

            if($approve_status!=''){

             $strtTime='';
    if($approve_status==2){$strtTime="`start_time`='".date('Y-m-d H:i')."', ";}

    $mail="";
    $edbd_code=$this->getEdbdcode($ack);
    $currentsts=$this->getStatus($ack);
    
    if($approve_status==3){
        $up="`sts`='".$approve_status."', ";
        $to=$this->employeedetails->getMailId($getUser['rqstdby']);
        $click="";
        $mail=1;
    }
     if($approve_status==2){
    
        if($edbd_code==0 || $edbd_code==''){
            $up="`sts`='2', ";
            //$to="filetransfer@medha.com";
            $to='';
            $click="";
            $mail="";
        }else{
            $up="`sts`='7', ";
            $click="Please click <a href='http://192.168.132.27/msdpl.com_old/sap/quality_mgmt/nns_edbd_aprl.php?slno=".$ack."&emp=".$edbd_code."&sts=0'>Here</a> to Accept/Reject.";
            $to=$this->employeedetails->getMailId($edbd_code);
            $mail=1;
        }
    }
         if($currentsts=='7' && $edbd_code==$user_id){

                 $mainsts="";
                 if($approve_status=="2"){
                 $mainsts="8";
                   $approve_edpdstatus="1";
                 }
                 if($approve_status=="3"){
                    $mainsts="9";
                    $approve_edpdstatus="2";
                 }
                  $up="`sts`='".$mainsts."',`edbd_date`='".date('Y-m-d')."',`edbd_time`='".date('H:i:s')."', ";
                  $to='';
                  $click='';
                 $mail="";
                 $strtTime="`start_time`='".date('Y-m-d H:i')."' ";
                  $hod_cmnts=$hod_remarks;
                $updt="update `nns_usr_ntry` set ".$up."
                    `edbd_sts`='".$approve_edpdstatus."',`hod_dcsn`='2',`edbd_comnt`='".$hod_cmnts."',
                        ".$strtTime." where `slno`='".$ack."'";
                  $this->db->query($updt);
              }

    $hod_cmnts=$hod_remarks;
    if($currentsts!='7' ){

                  $approve_depttatus="";
                if($approve_status=="2"){
                   $approve_depttatus="1";
                 }
                 if($approve_status=="3"){
                    $approve_depttatus="2";
                 }

     $updt="update `nns_usr_ntry` set ".$up."
      `hod_dcsn`='".$approve_depttatus."',`hod_cmnts`='".$hod_cmnts."',
          ".$strtTime." `hod_code`='".$user_id."',
              `hod_date`='".date('Y-m-d')."', `hod_time`='".date('H:i:s')."'
              where `slno`='".$ack."'";
    $this->db->query($updt);
   
    }
    
    

    if($approve_status==2)
    {
        $body='';
        $table='';
        $from=$this->employeedetails->getMailId($user_id);
        $subject = "Online Request Accepted Reg.";
//        $cc=$hod_id;
        $cc="";
        $body.="Dear Sir,<br><br>The following are the requesting details: ";
        $table.='<table border="1">';

        $table.='<tr><td bgcolor="#CFECEC"><font  style="font-family:Times">Tag No&nbsp;:&nbsp;'.$ack.'</font></td>
            <td bgcolor="#CFECEC"><font  style="font-family:Times">Date:&nbsp;'.date('d-m-Y H:i').'</font></td>
                </tr>';
        $table.='<tr><td bgcolor="#FFF8C6"><font  style="font-family:Times"><b>Requitioner Name</b></font></td>
            <td bgcolor="#FFF8C6" colspan="3"><font color="#0080c0"  style="font-family:Times"><b>'.$this->employeedetails->getName($getUser['rqstdby']).'</b></font></td>
                </tr>';
        $table.='<tr><td bgcolor="#FFF8C6"><font  style="font-family:Times"><b>Department</b></font></td>
            <td bgcolor="#FFF8C6" colspan="3"><font color="#0080c0"  style="font-family:Times"><b>'.$this->employeedetails->getDept($getUser['rqstdby']).'</b></font></td>
                </tr>';
        $table.='<tr><td bgcolor="#FFF8C6"><font  style="font-family:Times"><b>Requitioner Designation</b></font></td>
            <td bgcolor="#FFF8C6" colspan="3"><font color="#0080c0"  style="font-family:Times"><b>'.$this->employeedetails->getDesignation($getUser['rqstdby']).'</b></font></td>
                </tr>';
        $table.='<tr><td bgcolor="#FFF8C6"><font  style="font-family:Times"><b>Request Category</b></font></td>
            <td bgcolor="#FFF8C6" colspan="3"><font color="#0080c0"  style="font-family:Times"><b>'.$this->getProblemType($getUser['pb_type']).'</b></font></td>
                </tr>';
        $table.='<tr><td bgcolor="#FFF8C6"><font  style="font-family:Times"><b>Request Type</b></font></td>
            <td bgcolor="#FFF8C6" colspan="3"><font color="#0080c0"  style="font-family:Times"><b>'.$this->getProblemSubType($getUser['pb_sub_type']).'</b></font></td>
                </tr>';
        $table.='<tr><td bgcolor="#FFF8C6"><font  style="font-family:Times"><b>Tag Description</b></font></td>
            <td bgcolor="#FFF8C6" colspan="3"><font color="#0080c0"  style="font-family:Times"><b>'.$getUser['req_desc'].'</b></font></td>
                </tr>';
        $table.='<tr><td bgcolor="#FFF8C6"><font style="font-family:Times"><b>HoD Comments</b></font></td>
            <td bgcolor="#FFF8C6"><font  style="font-family:Times" color="#153E7E"><b><i>'.$hod_cmnts.'</i></b></font></td>
                </tr>';
        $table.='</table>';

        $body.=$table."<br>".$click."<br></br><i> Regards,</i><br>".$this->employeedetails->getFirstName($this->session->userdata('user_id'))."</html>";
        $bcc="";

        if(base_url()=="http://192.168.132.27/rewamp/"){
        $from=$this->employeedetails->getMailId($user_id);
        $to="";
        $cc="";
        $bcc="";
        }
$bcc=$this->employeedetails->getMailId(903916);
        $mailArray=array('from'=>$from,
                    'to'=>$to,
                    'cc'=>$cc,
                    'bcc'=>$bcc,
                    'subject'=>$subject,
                    'body'=>$body);
       $this->utilities->sendingmail($mailArray);


    }elseif($approve_status==3){
        $from=$this->employeedetails->getMailId($user_id);
        $subject = "Online Request Rejected Reg.";
        $body='';
        $body.="Dear ".$this->employeedetails->getName($getUser['rqstdby']).",<br><br>";
        $body.="I have <b>REJECTED</b> the tag no:".$ack;
        $body.=" For the following reason ".$hod_cmnts;
        $body.="<br></br><i>Regards,</i><br>".$this->employeedetails->getFirstName($user_id);
        $cc=$from.",extfiletransfer@medha.com";
        $bcc="";

         if(base_url()=="http://192.168.132.27/rewamp/"){
        $from=$this->employeedetails->getMailId($user_id);
        $to="";
        $cc="";
        $bcc="";
        }
$bcc=$this->employeedetails->getMailId(903916);
          $mailArray=array('from'=>$from,
                    'to'=>$to,
                    'cc'=>$cc,
                    'bcc'=>$bcc,
                    'subject'=>$subject,
                    'body'=>$body);

//print_r($mailArray);
       $this->utilities->sendingmail($mailArray);

    }

           // $this->nns_details->setApprove($array,$ack,$this->input->post('approve'.$i));

        }
     }
    }

    if($role=='MD'){
        $approve_status='';
        for($i=1;$i<=$records;$i++)
        {

            $approve_status=$this->input->post('approve'.$i);
            $ack=$this->input->post('ack'.$i);
            $hod_remarks=$this->input->post('hod_remarks'.$i);
            $qry="SELECT *  FROM `nns_usr_ntry` WHERE `slno` ='".$ack."'";
             $data=$this->db->query($qry)->result_array();
              foreach($data as $getUser);

            if($approve_status!=''){


   $strtTime='';
    $sts="";
   $approve_edpdstatus="";
    if($approve_status==2){
        $sts="`sts`='8',";
        $strtTime="`start_time`='".date('Y-m-d H:i:s')."', ";
        $approve_edpdstatus=1;
    }else{
        $strtTime="`start_time`='".date('Y-m-d H:i:s')."', ";
        $sts="`sts`='9',";
        $approve_edpdstatus=2;
    }


    $edpdcommnet=$hod_remarks;

    $updt="update `nns_usr_ntry` set ".$sts."
      `edbd_sts`='".$approve_edpdstatus."',`edbd_comnt`='".$edpdcommnet."',
             ".$strtTime." `edbd_date`='".date('Y-m-d')."', `edbd_time`='".date('H:i:s')."'
              where `slno`='".$ack."'";
//echo $updt;
//return;

     $this->db->query($updt);

    if($approve_status==2)
    {
        $to="extfiletransfer@medha.com";
        $from=$this->employeedetails->getMailId($user_id);
        $cc=$this->employeedetails->getMailId($getUser['rqstdby']);
        $subject = "Online Request Accepted Reg.";
        $body='';
        $body.="Dear N&S,<br><br>";
        $body.="I have <b>ACCEPTED</b> the tag no:".$ack;
        $body.="<br></br><i> Regards,</i><br>".$this->employeedetails->getFirstName($user_id);
        $bcc=$this->employeedetails->getMailId(903916).",".$this->employeedetails->getMailId(901109);

        if(base_url()=="http://192.168.132.27/rewamp/"){
        $from=$this->employeedetails->getMailId($user_id);
        $to="";
        $cc="";
        $bcc="";
        }

        $mailArray=array('from'=>$from,
                    'to'=>$to,
                    'cc'=>$cc,
                    'bcc'=>$bcc,
                    'subject'=>$subject,
                    'body'=>$body);

         //print_r($mailArray);
       $this->utilities->sendingmail($mailArray);

    }
    elseif($approve_status==3)
    {
        $to=$this->employeedetails->getMailId($getUser['rqstdby']);
        $from=$this->employeedetails->getMailId($user_id);
        $subject = "Online Request Rejected Reg.";
        $body='';
        $body.="Dear ".$this->employeedetails->getName($getUser['rqstdby']).",<br><br>";
        $body.="I have <b>REJECTED</b> the tag no:".$ack;
        $body.=" For the following reason ".$hod_remarks;
//        $body.="<br></br><i>Regards,</i><br>".$this->employeedetails->getDept($getUser['rqstdby']);
        $body.="<br></br><i> Regards,</i><br>".$this->employeedetails->getFirstName($user_id);
        $cc="extfiletransfer@medha.com";
        $bcc=$this->employeedetails->getMailId(903916).",".$this->employeedetails->getMailId(901109);

        if(base_url()=="http://192.168.132.27/rewamp/"){
            $from=$this->employeedetails->getMailId($user_id);
            $to="";
            $cc="";
            $bcc="";
        }

        $mailArray=array('from'=>$from,
                    'to'=>$to,
                    'cc'=>$cc,
                    'bcc'=>$bcc,
                    'subject'=>$subject,
                    'body'=>$body);

         //print_r($mailArray);
       $this->utilities->sendingmail($mailArray);
    }
           //print_r($array);
           //echo $ack;
            //$this->nns_details->setApprove($array,$ack,$this->input->post('approve'.$i));
        }

     }
    }

    redirect('inbox/nns/index');
    }



 function getEdbdcode($data)
    {

         $code=$this->utilities->getConditionData(array('table'=>'nns_usr_ntry',
                'field'=>'edbd_code','required_field'=>'edbd_code'
   ,'condition'=>' and `slno`="'.$data.'" '));
  return $code;
    }
     function getProblemType($data)
    {

         $pb_type=$this->utilities->getConditionData(array('table'=>'nns_pb_type_mstr',
                'field'=>'pb_type','required_field'=>'pb_type'
   ,'condition'=>' and `slno`="'.$data.'" '));
  return $pb_type;
    }
     function getProblemSubType($data)
    {

         $pb_sub_type=$this->utilities->getConditionData(array('table'=>'nns_pb_type_mstr',
                'field'=>'pb_sub_type','required_field'=>'pb_sub_type'
   ,'condition'=>' and `slno`="'.$data.'" '));
  return $pb_sub_type;
    }
    
     function getStatus($data)
    {

         $sts=$this->utilities->getConditionData(array('table'=>'nns_usr_ntry',
                'field'=>'sts','required_field'=>'sts'
   ,'condition'=>' and `slno`="'.$data.'" '));
  return $sts;
    }

}

/* End of file welcome.php */
/* Location: ./application/controllers/welcome.php */