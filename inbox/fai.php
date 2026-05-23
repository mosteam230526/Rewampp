<?php

/*
 * To change this template, choose Tools | Templates
 * and open the template in the editor.
 */

/**
 * Description of fai
 *
 * @author bg903916
 */
class fai extends CI_Controller
{
    //put your code here
    public function __construct() {
        parent::__construct();
        $this->load->model('employeedetails',"",true);
          $this->load->model('leavedetails',"",true);
          $this->load->model('kaizendetails',"",true);
          $this->load->model('faimodel',"",true);
          $this->load->model('inbox/fai_details',"",true);
          $this->load->library('utilities');
          $this->load->library('form_validation');
          $this->load->library('navigationmenu');
          $this->load->model('inbox/header_model');
    }
    
    function index()
    {
        $data['title']="Inbox";
        $data['empcode']=$this->session->userdata("user_id");
        $data['employeedetails']=$this->employeedetails->getEmployeeName($this->session->userdata("user_id"));
        $data['navigationmenu']=$this->navigationmenu->navigationTabs();
        $arr['page'] = 'cms';
        $titleData['title']="FAI";

        $user_id=$this->session->userdata("user_id");
        $qry="select * from `fai_details` where `hod_sts`='0' and `hod`='".$user_id."'";
        $arr['fai_data'] = $this->db->query($qry)->result_array();
        $arr['records']=@count($arr['fai_data']);
        $this->load->view('header',$data);
        $this->load->view('title',$titleData);
        $this->load->view('inbox/faiManageCMS',$arr);
        $this->load->view('footer');
    }
    
    function setApprove()
    {
        $fai_ref=$this->input->post('fai_ref');
        $hod_sts=$this->input->post('hod_sts');
        $hod_comm=$this->input->post('hod_comm');
        for($i=0;$i<count($hod_sts);$i++)
        {            
            if($hod_sts[$i]!='')
            {
                $data=array('hod_date'=>date('Y-m-d'),'hod_sts'=>$hod_sts[$i],'hod_comm'=>$hod_comm[$i]);
                //print_r($data);
                $this->faimodel->updateData('fai_details',array('fai_ref'=>$fai_ref[$i]),$data);
            }            
        }
        redirect('inbox/fai/index');
    }
}

?>
