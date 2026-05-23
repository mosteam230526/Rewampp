<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Qms extends CI_Controller {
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
          $this->load->model('inbox/qms_model',"",true);
          $this->load->library('utilities');
          $this->load->library('form_validation');
           $this->load->library('navigationmenu');
            $this->load->model('inbox/header_model');

    }

    public function index() {

        $data['title']="EDP";
        $data['empcode']=$this->session->userdata("user_id");
        $data['employeedetails']=$this->employeedetails->getEmployeeName($this->session->userdata("user_id"));
        $data['navigationmenu']=$this->navigationmenu->navigationTabs();
        $titleData['title']="ECM";

        $user_id=$this->session->userdata("user_id");
        $qry ="SELECT * FROM `main_tr_nd_usr` WHERE `approve_by`='".$user_id."' and `rqstd_date`>'2017-01-01' and `approve_sts`='0'" ;
        $maindata = $this->db->query($qry)->result_array();

       /// print_r($maindata);
      //exit;
     $arr['records']=@count($maindata);

$approve_status='';
$main_data='';
$i=1;
                    foreach($maindata as $key => $val){


          $disbled='';
//          $approve_status='<input type="radio" value="1" title="Approve" onClick="getReasonBox('.$i.',1)" name="approve'.$i.'" '.$disbled.'>
//                    <input type="radio" value="2" title="Reject"  onClick="getReasonBox('.$i.',2)" name="approve'.$i.'" '.$disbled.'>
//                        <!--<br><textarea id="hod_remarks'.$i.'" name="hod_remarks'.$i.'" ></textarea>-->';


           if($val['highpriority_tag']!='Y'){
               $approve_status='<input type="radio" value="1" title="Approve" onClick="getReasonBox('.$i.',1)" name="approve_sts'.$i.'" '.$disbled.'>
                    <input type="radio" value="2" title="Reject"  onClick="getReasonBox('.$i.',2)" name="approve_sts'.$i.'" '.$disbled.'>
                        <br><textarea id="hod_remarks'.$i.'" class="textareawidth" name="hod_remarks'.$i.'" ></textarea>';

                                   } else{
                                 
                                    $approve_status='<input type="radio" value="req" title="Approve" onClick="getReasonBox('.$i.',1)" name="approve_sts'.$i.'" '.$disbled.'>
                    <input type="radio" value="notreq" title="Reject"  onClick="getReasonBox('.$i.',2)" name="approve_sts'.$i.'" '.$disbled.'>
                        <br><textarea id="hod_remarks'.$i.'" class="textareawidth" name="hod_remarks'.$i.'" ></textarea>';
                                    }



                $main_data.='<tr>
                      <input type="hidden" name="records" value="'.$arr['records'].'" style="width:20px" readonly >
                     <input type="hidden" name="ack'.$i.'" value="'.$val['slno'].'" style="width:20px" readonly >
                      <td>'.$val['slno'].'</td>
                      <td>'.$val['rqstd_date'].'</td><td>'.$this->employeedetails->getName($val['rqstnr']).'</td>
                      <td>'.$this->getModuletype($val['module']).'</td>
                     <td><textarea class="fontcolor_div" readonly onfocus="textareaAdjust(this)">'.$val['desc'].'</textarea></td>
                     <td>'.$approve_status.'</td>

                  </tr>';

           $i++;
                    }


   $arr['main_list']=$main_data;


        $this->load->view('header',$data);
        $this->load->view('title',$titleData);
        $this->load->view('inbox/qmsview',$arr);
        $this->load->view('footer');


    }

       function setApprove()
    {

//print_r($_POST);
//exit;
        $records=$this->input->post('records');
        $user_id=$this->session->userdata("user_id");
        $role=$this->employeedetails->getAssRole($user_id);

        $approve_status='';
        for($i=1;$i<=$records;$i++)
        {

     $approve_status=$this->input->post('approve_sts'.$i);
        if($approve_status!=''){
        $hod_remarks=$this->input->post('hod_remarks'.$i);
     
         $array=array(
                    'approve_sts'=>$approve_status,
                    'rqstd_date'=>date('Y-m-d'),
                    'approve_timestamp'=>date('Y-m-d H:i:s'),
                );

            $ack=$this->input->post('ack'.$i);


              $currentdate=date('Y-m-d');
              $current_time=date('H:i');
              $result=$this->check_timeholidays_reqdateonly($currentdate,0);

               if($current_time >'16:00'){
                  for($j=1;$j<5;$j++){
                     $incr_date=$this->check_timeholidays_reqdateonly($currentdate,$j);
                     if($incr_date==1){
                         continue;
                     }else{
                         $requested_date[]=date('Y-m-d',strtotime($currentdate. '+ '.$j.' days'));
                         break;
                     }
                  }
              }
              else if($result==1){
                 for($j=1;$j<5;$j++){
                     $incr_date=$this->check_timeholidays_reqdateonly($currentdate,$j);
                     if($incr_date==1){
                         continue;
                     }else{
                         $requested_date[]=date('Y-m-d',strtotime($currentdate. '+ '.$j.' days'));
                         break;
                     }
                  }
              }else{
                 $requested_date[]= date('Y-m-d');
              }


              if(is_numeric($approve_status)){
         $update="update `main_tr_nd_usr` set rqstd_date='".$requested_date[0]."', `approve_sts`='".$approve_status.",`sts`=0,',`approve_timestamp`='".date('Y-m-d H:i:s')."'
                where `slno`='".$ack."'";
                $this->db->query($update);
       }else{
         $update="update `main_tr_nd_usr` set rqstd_date='".$requested_date[0]."',`approve_sts`=1,`sts`=0,`high_prioritytag_sts`='".$approve_status."',
            `approve_timestamp`='".date('Y-m-d H:i:s')."'
                where `slno`='".$ack."'";
                $this->db->query($update);
       }





$maxid=$this->utilities->getColMax(array('table_name'=>'main_tr_nd_histry', 'column_name'=>'slno','default_condition'=>'delete1=0', 'condition'=>'','debug'=>false));
                $insert_request=array('slno'=>$maxid,
                                    'main_tr_slno'=>$ack,
                                    'resp'=>'',
                                    'user'=>'',
                                    'date'=>date('Y-m-d'),
                                    'remarks'=>$hod_remarks,
                                    'createdby'=>$this->session->userdata("user_id"),
                                 
                                   );
                //print_r($insert_request);
$ntry_data=$this->utilities->insert(array('table'=>'main_tr_nd_histry','ntry_data'=>$insert_request));

 $qry="SELECT *  FROM `main_tr_nd_usr` WHERE `slno` ='".$ack."'";
 $data=$this->db->query($qry)->result_array();
 foreach($data as $tagData);
 
if($approve_status==1 || $approve_status=='req'){
    if($tagData['module']==1){
        $titleHeader="SAP Team";
    }
    else if($tagData['module']==2){
        $titleHeader="QMS Team";
    }
    $to=$this->getTeamModuleMailId($tagData['module']);
    $cc=$this->employeedetails->getMailId($tagData['rqstnr']);
     $bcc="";
    if($approve_status=='req'){
        $link="The above tag Accepted as High Priority Tag.";
    }else{
       $link="The above tag Accepted.";
    }

    $subject = "Reg:Request $role Approved";

} else{
    
    $titleHeader=$this->employeedetails->getName($tagData['rqstnr']);

    $to=$this->employeedetails->getMailId($tagData['rqstnr']);
    $cc="";
    $bcc="";
    if($approve_status==2){
       $link="The above tag Rejected.";
    }else {
       $link="The above tag Not Accepted as High Priority Tag.";
    }
    $subject = "Reg:Request $role Rejected";
}
 $from=$this->employeedetails->getMailId($user_id);
if(base_url()=="http://192.168.0.27/rewamp/"){
        $from=$this->employeedetails->getMailId($user_id);
        $to=$this->employeedetails->getMailId('903916');
        $cc="";
        $subject = "Reg:Request $role Rejected";
        }
$body='';
$body.="Dear $titleHeader,<br>";
$body.="&nbsp;&nbsp;The below tag requested status.<br>";
$body.="<table border='1'>";
$body.="<tr><td><font>Tag Description</font></td><td><font color='#0080c0'><b><i>".$tagData['desc']."</i></b></font></td></tr>";
$body.="<tr><td><font>Requested By</font></td><td><font>".$this->employeedetails->getName($tagData['rqstnr'])."</font></td></tr>";
$body.="<tr><td><font>Approved By</font></td><td><font>".$this->employeedetails->getName($user_id)."</font></td></tr>";
$body.="<tr><td><font>Status</font></td><td><font>".$link."</font></td></tr>";
$body.="</table>";
$body.="<br><br><u>Thanks & Regards</u>,<br><i>".$this->employeedetails->getName($this->session->userdata('user_id'))."</i>";

$mailArray=array('from'=>$from,
                    'to'=>$to,
                    'cc'=>$cc,
                    'bcc'=>$bcc,
                    'subject'=>$subject,
                    'body'=>$body);

//print_r($mailArray);
        $this->utilities->sendingmail($mailArray);

          // $this->qms_model->setApprove($array,$ack,$this->input->post('approve'.$i));
        }
           
     }
        redirect('inbox/qms/index');

    }

function getTeamModuleMailId($data)
    {

         $mode=$this->utilities->getConditionData(array('table'=>'module_master',
                'field'=>'team_mail_id','required_field'=>'team_mail_id'
   ,'condition'=>' and `mod_code`="'.$data.'" '));
	return $mode;
    }

    function getModuletype($id)
    {
          if($id=='1'){
           $name="SAP";
          }else{
             $name="MOS";
          }
          return $name;
    }

    function check_timeholidays_reqdateonly($date,$i)
{
    $requested_date=date('Y-m-d',strtotime($date. '+ '.$i.' days'));
    $year=date('Y');
    $checkholiday_query="SELECT date FROM `yeasr_master` WHERE date='".$requested_date."' and  (`hci`=1 OR `dt`=1 OR `dws`='MOFF') and `loc`='MSFA' AND delete1=0 AND `year`='".$year."'";
    $reqdate_query=mysql_query($checkholiday_query);
    $numof_rows=mysql_num_rows($reqdate_query);
    return $numof_rows;
}
}

?>
