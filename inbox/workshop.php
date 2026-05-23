<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Workshop extends CI_Controller {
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
          $this->load->model('inbox/workshop_model',"",true);
          $this->load->library('utilities');
          $this->load->library('form_validation');
          $this->load->library('navigationmenu');
          $this->load->model('inbox/header_model');
//         if (!$this->session->userdata('is_admin_login')) {
//            redirect('admin/home');
//        }
    }

    public function index() {


         $data['title']="Workshop";
        $data['empcode']=$this->session->userdata("user_id");
        $data['employeedetails']=$this->employeedetails->getEmployeeName($this->session->userdata("user_id"));
       $data['navigationmenu']=$this->navigationmenu->navigationTabs();
       $titleData['title']="Workshop";

      $user_id=$this->session->userdata("user_id");
      $qry="SELECT * FROM `workshop_lpo_ntry` where `delete1`='0' and `hod_status`='0' and `hod_code`= '".$user_id."' ";
       $maindata = $this->db->query($qry)->result_array();

     $arr['records']=@count($maindata);

$approve_status='';
$main_data='';
$i=1;
                    foreach($maindata as $key => $val){


$disbled='';
          $approve_status='<input type="radio" value="1" title="Approve"  onClick="getReasonBox('.$i.',1)" name="approve'.$i.'" '.$disbled.'>
                    <input type="radio" value="2" title="Reject" onClick="getReasonBox('.$i.',2)" name="approve'.$i.'" '.$disbled.'>
                    <br><textarea class="textareawidth"  id="hod_remarks'.$i.'" name="hod_remarks'.$i.'" ></textarea>';



                $main_data.='<tr>
                      <input type="hidden" name="records" value="'.$arr['records'].'" style="width:20px" readonly >
                     <input type="hidden" name="ack'.$i.'" value="'.$val['uniq_slno'].'" style="width:20px" readonly >
                      <td>'.$val['uniq_slno'].'</td><td>'.$val['empcode'].'</td>
                      <td>'.$this->employeedetails->getName($val['empcode']).'</td>
                      <td>'.$this->employeedetails->getDept($val['empcode']).'</td>
                      <td>'.$val['matnr'].'</td>
                      <td>'.$this->getPurpose_name($val['purpose_id']).'</td>
                      <td>'.$val['qty'].'</td>
                     <td>'.$val['remarks'].'</td>
                     <td>'.$val['actuval_req_date'].'</td>
                     <td>'.$approve_status.'</td>

                  </tr>';

           $i++;
                    }


   $arr['main_list']=$main_data;

        $this->load->view('header',$data);
        $this->load->view('title',$titleData);
        $this->load->view('inbox/workshop_view',$arr);
        $this->load->view('footer');

    }

     function setApprove()
    {

//print_r($_POST);
//exit;

        $records=$this->input->post('records');
        $user_id=$this->session->userdata("is_admin_login");


        $approve_status='';
        for($i=1;$i<=$records;$i++)
        {
if($this->input->post('approve'.$i)!=''){
        $approve_status=$this->input->post('approve'.$i);
        $hod_remarks=$this->input->post('hod_remarks'.$i);
         $array=array(
                    'hod_status'=>$approve_status,
                    'hod_timestamp'=>date('Y-m-d'),
                    'hod_remarks'=>$hod_remarks,
                );

            $ack=$this->input->post('ack'.$i);

           //print_r($array);
           //echo $ack;

           $this->workshop_model->setApprove($array,$ack);
             $upto_hod_details=$this->workshop_model->getslectedlist($ack);
             //print_r($upto_hod_details);
             foreach ($upto_hod_details as $data);

            $this->hod_to_workshopmail($data,$approve_status);

}
            redirect('inbox/workshop/index');
     }


    }

 function get_category($cat_id)
    {

         $cat_name=$this->utilities->getConditionData(array('table'=>'maintenance_cotegory_master',
                'field'=>'cat_name','required_field'=>'cat_name'
   ,'condition'=>' and `cat_no`="'.$cat_id.'" '));
	return $cat_name;
    }
       function getPurpose_name($array=array())
{


    $purname=$this->utilities->getConditionData(array('table'=>'workshop_purpose_master_lpo',
                'field'=>'purpose_name','required_field'=>'purpose_name'
   ,'condition'=>' and `purpose_id`="'.$array['purpose_id'].'" '));
	return $purname;
}
function hod_to_workshopmail($upto_details,$hod_status)
{

$mdesc=$this->utilities->getShortText($upto_details['matnr']);
if($mdesc!='')
{
    $mdesc=$mdesc;
}else{
    $mdesc="N/A";
}

    $body='';
        $body.='<html><body bgcolor="#CDCD9C" >';
        $body.='<i>Dear Associate</i><br /></br>';
  $body.='The following deatails are below<br /></br>';
    $body.='<table class="bordered" border="1" cellspacing="0" width="100%">
<thead>
<tr>
<th>Associate Code</th>
<th width="15%">Name</th>
<th>Department</th>
<th>Material Code</th>
<th>Material Desc</th>
<th>Purpose</th>
<th>Qty</th>
<th>Remarks</th>
<th>Requested date</th>
<th>Hod Name</th>
<th>Hod Status</th>
</tr>
<td>'.$upto_details['empcode'].'</td><td>'.$this->employeedetails->getName($upto_details['empcode']).'</td><td>'.$this->employeedetails->getDept($upto_details['empcode']).'</td><td>'.$upto_details['matnr'].'</td><td>'.$mdesc.'</td><td>'.$this->getPurpose_name($upto_details['purpose_id']).'</td><td>'.$upto_details['qty'].'</td><td>'.$upto_details['remarks'].'</td><td>'.$upto_details['request_date'].'</td>
    <td>'.$this->employeedetails->getName($this->session->userdata('user_id')).'</td><td>'.$this->workshop_model->getStatus($hod_status).'</td>

</thead>';

    $body.='</table><br>';

    $body.='<br><br>Regards,<br>';
    $body.='<em>'.$this->employeedetails->getName($this->session->userdata('user_id')).'</em>';
    $body.='</body></html>';



    $from=$this->employeedetails->getMailId($this->session->userdata('user_id'));

    if($hod_status=="1"){

    //$to="workshop@medhaindia.com";
        $to=$this->employeedetails->getMailId('903916');
      $cc=$this->employeedetails->getMailId($upto_details['empcode']);
    $subject='Workshop: Request Regards-'.$upto_details['uniq_slno'].' '. 'is Approved';
    }
    else{
         $to=$this->employeedetails->getMailId($upto_details['empcode']);
      $cc='';
    $subject='Workshop: Request Regards-'.$upto_details['uniq_slno'] .' '.' is Rejected';

    }



     $bcc=$this->employeedetails->getMailId('903916');

    $mailArray=array('from'=>$from,
                    'to'=>$to,
                    'cc'=>$cc,
                    'bcc'=>$bcc,
                    'subject'=>$subject,
                    'body'=>$body);

//print_r($mailArray);
        $this->utilities->sendingmail($mailArray);

        unset($to,$cc,$bcc,$subject,$body);
}

}

/* End of file welcome.php */
/* Location: ./application/controllers/welcome.php */