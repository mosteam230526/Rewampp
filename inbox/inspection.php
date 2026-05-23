<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class inspection extends CI_Controller {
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
          $this->load->model('inbox/inspection_model',"",true);
          $this->load->library('utilities');
          $this->load->library('form_validation');
          $this->load->library('navigationmenu');
          $this->load->model('inbox/header_model');
//         if (!$this->session->userdata('is_admin_login')) {
//            redirect('admin/home');
//        }
    }

    

     function inspectionlist(){
    
    $data['title']="Inspection LIST";
        //$empcode=$this->employeedetails->getEmpcodeFromMd5($this->uri->segment(3));
        $empcode=$this->session->userdata("user_id");
        $emp_ncrpty=$this->employeedetails->getMd5FromEmp($empcode);
        $data['empcode']=$empcode;
        $data['employeedetails']=$this->employeedetails->getEmployeeName($empcode);
        $data['empDept']=  $this->employeedetails->getDept($empcode);
        $data['navigationmenu']=$this->navigationmenu->navigationTabs();
        $this->load->view('header',$data);

        $titleData['title']="Inspection LIST";
        $this->load->view('title',$titleData);
        
    
         
           $getAdminList=$this->inspection_model->inspectionlist(); //to get all records under HOD  from db
        //    echo $this->db->last_query();exit;
           
           $i=1;$nav_tools['tr']='';
       foreach($getAdminList as $row)
        {   
                $file=$row->drawfile;
                $file_link="";
                if($file!=""){
                    $file_link="<a href='".base_url()."index.php/inspection/downloaddrwfile/".$row->materialcode."' class='form-submit-ajax'>DRW PDF</a>";
                }
                $file_link_reg="";
                $file_reg=$row->reginsfile;
                if($file_reg!=""){
                    $file_link_reg="<a href='".base_url()."index.php/inspection/downloadregfile/".$row->materialcode."' class='form-submit-ajax'>Reg.Insp</a>";
                }
            
           
            $nav_tools['tr'].="<tr>
                <td><input type='radio' id='approve".$i."' name='approve".$i."' value='1' /><label>Approve</label><br />
                    <input type='radio' id='reject".$i."'  name='approve".$i."' value='2'/><label>Reject</label></td>
                <td><input type='hidden' id='materialcode' name='materialcode[]' value='".$row->materialcode."' />
                    <input type='hidden' id='createdby' name='createdby[]' value='".$row->createdby."' />
                    $row->materialcode<br />
                    <a href='".base_url()."index.php/inspection/inspection_view/".$row->materialcode."/'>View</a></td>        
                <td>".$this->utilities->getShortText($row->materialcode)."</td>
                <td>".$row->number_of_dimensions."</td>       
                <td>".$this->utilities->getDateFormat($row->ntry_date,'-','-')."</td>           
                <!--<td>".$this->utilities->getDateFormat($row->update_date,'-','-')."</td>-->        
                <td>".$this->employeedetails->getName($row->createdby)."</td>
                  <td>
                    <a  href='".base_url()."index.php/inspection/lpopdf/".urlencode(base64_encode($row->materialcode))."'>QP</a>
                    <a  href='".base_url()."index.php/inspection/dirpdf/".urlencode(base64_encode($row->materialcode))."'>FAI</a>
                    <a  href='".base_url()."index.php/inspection/sfpdf/".urlencode(base64_encode($row->materialcode))."'>SFQP</a>
                    <input type='button' name='pdfgen' id='pdfgen' onclick='pdfList1(".$row->materialcode.")' class='form-submit-ajax' value='PDF'><br>
                    <input type='button' name='pdfdirpdf' id='pdfdirpdf' onclick='pdfDIRList(".$row->materialcode.")' class='form-submit-ajax' value='DIR PDF'><br>
                    <input type='button' name='pdfsfpdf' id='pdfsfpdf' onclick='pdfSFList(".$row->materialcode.")' class='form-submit-ajax' value='SF PDF'><br>
                        ".$file_link."<br>".$file_link_reg."
                    </td>     
                </tr>";
            
            $i++;
        } 
        if($this->session->userdata("user_id")=='900064' || $this->session->userdata("user_id")=='903916'){
            $this->load->view('inbox/inspectionlist',$nav_tools);
        }else{
            $this->load->view('error');
        }
    //}
     $this->load->view('footer');
    }
    function updatehodlist(){
        
        $createdby=$this->input->post('createdby');
        $materialcode=$this->input->post('materialcode');
        
        for($i=1;$i<=count($createdby);$i++){
            
                    //$approve=isset($_POST['approve'.($i)]) ? 1 : 0;
                    $approve=$this->input->post('approve'.($i));
                    if($approve =='1'){ 
                            //echo $approve."---".$materialcode[$i-1]."---".$createdby[$i-1]."<br>";
                            $this->inspection_model->updatehod($approve,$materialcode[$i-1],$createdby[$i-1]);
                        }
                        elseif($approve =='2'){ 
                            //echo $approve."---".$materialcode[$i-1]."---".$createdby[$i-1]."<br>";
                            $this->inspection_model->updatehod($approve,$materialcode[$i-1],$createdby[$i-1]);
                        }
                    }
         redirect('inbox/inspection/inspectionlist');
    }
}

/* End of file welcome.php */
/* Location: ./application/controllers/welcome.php */