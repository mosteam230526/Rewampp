<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Maintainance extends CI_Controller {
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
          $this->load->library('utilities');
          $this->load->library('form_validation');
          $this->load->library('navigationmenu');
          $this->load->model('inbox/header_model');
//         if (!$this->session->userdata('is_admin_login')) {
//            redirect('admin/home');
//        }
    }

    public function index() {


        $data['title']="Maintainace";
        $data['empcode']=$this->session->userdata("user_id");
        $data['employeedetails']=$this->employeedetails->getEmployeeName($this->session->userdata("user_id"));
       $data['navigationmenu']=$this->navigationmenu->navigationTabs();
       $titleData['title']="Maintainace";
        $arr['page'] = 'Maintainace';

        $user_id=$this->session->userdata("user_id");
       
        $qry ="SELECT * FROM `maintenance_ntry` where `hod`='".$user_id."'
                                   and `approval`='1' and `hod_sts`='0' ";
       $maindata = $this->db->query($qry)->result_array();

        //print_r($maindata);
        //exit;
     $arr['records']=@count($maindata);

$approve_status='';
$main_data='';
$i=1;
                    foreach($maindata as $key => $val){


$disbled='';
          $approve_status='<input type="radio" value="1"  title="Approve" onClick="getReasonBox('.$i.',1)" name="approve'.$i.'" '.$disbled.'>
                    <input type="radio" value="2" title="Reject" onClick="getReasonBox('.$i.',2)" name="approve'.$i.'" '.$disbled.'>
                    <br><textarea id="hod_remarks'.$i.'" class="textareawidth" name="hod_remarks'.$i.'" ></textarea>';



                $main_data.='<tr>
                      <input type="hidden" name="records" value="'.$arr['records'].'" style="width:20px" readonly >
                     <input type="hidden" name="ack'.$i.'" value="'.$val['uniq_slno'].'" style="width:20px" readonly >
                     <input type="hidden" name="req'.$i.'" value="'.$val['req'].'" style="width:20px" readonly >
                      <td>'.$val['uniq_slno'].'</td><td>'.$val['req'].'</td>
                      <td>'.$this->employeedetails->getName($val['req']).'</td>
                      <td>'.$this->employeedetails->getDesignation($val['req']).'</td>
                      <td>'.$this->get_category($val['category']).'</td>
                      <td>'.$val['date'].'</td>
                      <td> <textarea class="fontcolor_div" readonly onfocus="textareaAdjust(this)">'.$val['desc'].'</textarea></td>
                     <td>'.$approve_status.'</td>

                  </tr>';
        
           $i++;
                    }


   $arr['main_list']=$main_data;


        $this->load->view('header',$data);
        $this->load->view('title',$titleData);
        $this->load->view('inbox/maintaince_view',$arr);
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

        $approve_status=$this->input->post('approve'.$i);
        $req=$this->input->post('req'.$i);
        if($approve_status!=''){
        $hod_remarks=$this->input->post('hod_remarks'.$i);
         $array=array(
                    'hod_sts'=>$approve_status,
                    'hod_date'=>date('Y-m-d'),
                    'hod_remarks'=>$hod_remarks,
                    'adopt_type'=>'',
                    'approval'=>'0',
                    'ass'=>'0',
                );
            
            $ack=$this->input->post('ack'.$i);

           //print_r($array);
           //echo $ack;

            $this->maintainace_model->setApprove($array,$ack,$this->input->post('approve'.$i));


              if($approve_status==1){
                $stat="Accepted";
            }if($approve_status==2){
                $stat="Rejected";
            }
$bodyMain='';
            //$to="maintenance@medhaindia.com";

if(base_url()=="http://192.168.132.27/rewamp/"){
        $from=$this->employeedetails->getMailId($user_id);
        $to=$this->employeedetails->getMailId('904456');
        $cc="";
        $bcc="";
        $subject="Maintenance Request ".$stat."-".$ack;
        }else{
            $to=$this->employeedetails->getMailId($req);
            $subject="Maintenance Request ".$stat."-".$ack;
            $from=$this->employeedetails->getMailId($user_id);
            $cc="maintenance@medha.com";
            $bcc="";
        }
            //$hodMaintAprovalLink="<a href='#.php?$maxMaintNo'>Click</a>";
            $bodyMain.="<html><body bgcolor='#eeeeee'>";
            $bodyMain.="Dear Associate,<br><br>";
            $bodyMain.="&nbsp;&nbsp;The following request<br>";
            $bodyMain.="<font color='#0080c0'><b><i>'".$this->getMaintenanceReqDesc($ack)."'</i></b></font><br>";
            $bodyMain.="i have ".$stat." with remarks ".$hod_remarks;
            $bodyMain.="<br><br>Regards,<br><i>".$this->employeedetails->getName($user_id)."</i>";
            $bodyMain.="</body></html>";
            $body=$bodyMain;
             $mailArray=array('from'=>$from,
                    'to'=>$to,
                    'cc'=>$cc,
                    'bcc'=>$bcc,
                    'subject'=>$subject,
                    'body'=>$body);

//print_r($mailArray);
        $this->utilities->sendingmail($mailArray);


         }
            redirect('inbox/maintainance/index');
        
     }
     

    }

 function get_category($cat_id)
    {

         $cat_name=$this->utilities->getConditionData(array('table'=>'maintenance_cotegory_master',
                'field'=>'cat_name','required_field'=>'cat_name'
   ,'condition'=>' and `cat_no`="'.$cat_id.'" '));
	return $cat_name;
    }

    function getMaintenanceReqDesc($id)
    {

         $desc=$this->utilities->getConditionData(array('table'=>'maintenance_ntry',
                'field'=>'`desc`','required_field'=>'desc'
   ,'condition'=>' and `uniq_slno`="'.$id.'" '));
	return $desc;
    }

     

}

/* End of file welcome.php */
/* Location: ./application/controllers/welcome.php */