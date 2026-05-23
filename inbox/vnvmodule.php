<?php
if(!defined('BASEPATH'))exit('No direct script access allowed');

class Vnvmodule extends CI_Controller
{
    function  __construct()
    {
        parent::__construct();
        $this->load->model('employeedetails',"",true);
        $this->load->helper(array('form'));
        $this->load->library('session');
        $this->load->library('navigationmenu');
        $this->load->library('utilities');
        $this->load->library('javascript');
        $this->load->library('table');
        $this->load->helper('text');
        $this->load->library('upload');
        $this->load->model('inbox/vnv_model');
        $this->load->model('inbox/header_model');

    }
    function getMultipleFilename($array=array())
    {

          $link='';
          $filename=$array['filename'];

          $url=$this->uri->segment(2);
          $save=$this->uri->segment(4);


        $foldername=$array['foldername'];
        $uniq_slno=$array['uniq_slno'];
        $mod_name=$array['mod_name'];
        $filename=$filename;
        $id=$array['id'];
        $fileid=$uniq_slno."_".$array['id'];

        //   if($url!="vnv_ucp_edit" && $url!="vnv_ucplist" && $url!="vnv_reports" && $url!="Hod_list" && $url!="main_hod_list" && $url!="secondlevel_list" && $url!="vnv_edit" && $url!="vnv_melist" && $url!="vnv_me_edit" && $url != "vnv_feedback"   ){
        //   //$delete_icon="<span  class='deleteview' ><a  href='".base_url()."index.php/vnvmodule/deletefile/".$array['foldername']."/".$array['uniq_slno']."/".$array['mod_name']."/".$filename."/".$url."/".$save."  '><img src='".base_url()."/public/images/onebit_33.png' width='15' height='15'/></a></span>";

          $delete_icon="";
        //   $delete_icon="<span  class='deleteview' id='att$fileid' onclick='del_nom_ajax($foldername,$uniq_slno,$id)'><img src='".base_url()."/public/images/onebit_33.png' width='15' height='15'/>
        //                 <input type='hidden' id='mod_name$id' value='$mod_name'>
        //                 <input type='hidden' id='filename$fileid' value='$filename'>
        //               </span>";

        //   }else{
        //      $delete_icon="";
        //   }
          
           $typename=$this->utilities->getConditionData(array('table'=>'vnv_entry',
                                            'field'=>'type','required_field'=>'type'
                                            ,'condition'=>' and `uniq_slno`="'.$array['uniq_slno'].'" '));
         // echo $this->db->last_query();
          if($url=="vnv_ucp_edit" && $typename!='VNV'){
               $delete_icon="<span  class='deleteview' id='att$fileid' onclick='del_nom_ajax($foldername,$uniq_slno,$id)'><img src='".base_url()."/public/images/onebit_33.png' width='15' height='15'/>
                        <input type='hidden' id='mod_name$id' value='$mod_name'>
                        <input type='hidden' id='filename$fileid' value='$filename'>
                      </span>";
          }
          
         // $link.=  " &nbsp;&nbsp;<span style='font-size:12px;' id='att_fi$fileid' title='$filename'><a  href='".base_url()."index.php/vnvmodule/downloadfile/".$array['foldername']."/".$array['uniq_slno']."/".$array['mod_name']."/".$filename."  '>$filename</a>
          //           </span >&nbsp;&nbsp;&nbsp;&nbsp;$delete_icon<br>";

             $link.=  " &nbsp;&nbsp;<span style='font-size:12px;' id='att_fi$fileid' title='$filename'><a  href='".base_url()."index.php/vnvmodule/downloadfile/".$array['uniq_slno']." ' >$filename</a>
                     </span >&nbsp;&nbsp;&nbsp;&nbsp;$delete_icon<br>";
          
       return $link;


    }
    function Hod_list()
    {
        $data['employeedetails']=$this->employeedetails->getEmployeeName($this->session->userdata("user_id"));
        $data['title']="VNV HOD List";
        $data['empcode']=$this->session->userdata("user_id");
        $data['employeedetails']=$this->employeedetails->getEmployeeName($this->session->userdata("user_id"));
        $data['navigationmenu']=$this->navigationmenu->navigationTabs();
        $data['empdept']=$this->employeedetails->getDept($data['empcode']);
        $this->load->view('header',$data);
        $titleData['title']="VNV Module";
        $this->load->view('title',$titleData);
        $nav_tools['navigation_tabs']="";
        $list=$this->vnv_model->get_hod_list();
        //  echo $this->db->last_query();exit;
        $list_display='';

        $i=1;
        if($list!="")
        {
            foreach ($list as $vnv_list)
            {
                $projectname=$this->utilities->getConditionData(array('table'=>'projects',
                            'field'=>'project','required_field'=>'project'
                            ,'condition'=>' and `project_no`="'.$vnv_list->product_code.'"'));            
                $j=1;
                $sub_list=$this->vnv_model->get_file_details($vnv_list->uniq_slno);
                $j=1;
                $vnv_atta='';
                foreach($sub_list as $file_details)
                {
                    $vnv_atta.=$this->getMultipleFilename(array('foldername'=>$file_details->foldername,'uniq_slno'=>$vnv_list->uniq_slno,
                                                                  'mod_name'=>$vnv_list->mod_name,'filename'=>$file_details->filename,'id'=>$j));
                    $j++;
                }
                $cir_name=array();
                $cir_list='';
                $cir_list=explode(",",$vnv_list->circu_list);
                for($i=0;$i<count($cir_list);$i++)
                {
                    $cir_name[]=$this->employeedetails->getName($cir_list[$i]);
                }
                $name_cr=implode(",  ",$cir_name);
                $edit_link="";
                if($vnv_list->track_status=='1' || $vnv_list->track_status=='8' ){
                    $edit_link="<a href='".base_url()."index.php/vnvmodule/vnv_hod_edit/".urlencode(base64_encode($vnv_list->uniq_slno))."/inbox'>Edit</a>";
                }elseif($vnv_list->track_status=='2' || $vnv_list->track_status=='3'){
                    $edit_link="<a href='".base_url()."index.php/vnvmodule/vnv_edit/".urlencode(base64_encode($vnv_list->uniq_slno))."/inbox'>Edit</a>";
                }

                $list_display.="<tr>";
                if($vnv_list->fieldtest == 'FT'){
                    $list_display.="<td>FT-$vnv_list->uniq_slno<br>
                        $edit_link";  
                            }else{
                $list_display.="<td>SR-$vnv_list->uniq_slno<br>
                                $edit_link
                                </td>";
                            }
                $list_display.="<td>$projectname</td><td>$vnv_list->specification_no</td><td>$vnv_list->mod_name</td>
                                <td>$vnv_list->version</td><td>$vnv_atta</td><td>$vnv_list->std_path</td><td>$vnv_list->rel_note</td><td>$vnv_list->rel_date</td>
                                <td style='font-size:10px;'>".$this->employeedetails->getName($vnv_list->rel_by)."</td><td style='font-size:10px;'>$name_cr</td>
                                ";
                $list_display.="</tr>";
                $i++;
            }
        }
        $nav_tools['list_display']=$list_display;

        // if($this->session->userdata("user_id")!="" ){
        //        $employeedetails=$this->session->userdata('employeedetails');
        //         if(count(@$employeedetails)>0){
        //             foreach(@$employeedetails as $employeedetails);
        //         }
        //         //if(@$this->session->userdata("user_id")=="903641" ||$this->session->userdata("user_id")=="902775"||$this->session->userdata("user_id")=="902172"   ){
        //         if($employeedetails->rolename!=''){
        //           $this->load->view('inbox/vnv_hod_list',$nav_tools);
        //         }else{
        //           $this->load->view('error');
        //     }
        // }
        $rolename=$this->employeedetails->getRoleName($this->session->userdata("user_id"));
        if($this->session->userdata("user_id")=="903641" ||$this->session->userdata("user_id")=="902775"||$this->session->userdata("user_id")=="902172" || $rolename!=''){
            $this->load->view('inbox/vnv_hod_list',$nav_tools);
        }
        else{
                $this->load->view('error');
        }
        $this->load->view('footer');
    }
    
    function ucp_list()
    {
        $data['employeedetails']=$this->employeedetails->getEmployeeName($this->session->userdata("user_id"));
        $data['title']="VNV HOD List";
        $data['empcode']=$this->session->userdata("user_id");
        $data['employeedetails']=$this->employeedetails->getEmployeeName($this->session->userdata("user_id"));
        $data['navigationmenu']=$this->navigationmenu->navigationTabs();
        $data['empdept']=$this->employeedetails->getDept($data['empcode']);
        $this->load->view('header',$data);
        $titleData['title']="VNV Module";
        $this->load->view('title',$titleData);
        $nav_tools['navigation_tabs']="";
        $list=$this->vnv_model->get_ucp_list();
        // echo $this->db->last_query();
        $list_display='';
        $i=1;
        if($list!="")
        {
            foreach ($list as $vnv_list)
            {
                $projectname=$this->utilities->getConditionData(array('table'=>'projects',
                            'field'=>'project','required_field'=>'project'
                            ,'condition'=>' and `project_no`="'.$vnv_list->product_code.'"'));             
                $j=1;
                $vnv_atta='';
                $cir_name=array();
                $cir_list='';
                $cir_list=explode(",",$vnv_list->circu_list);
                for($i=0;$i<count($cir_list);$i++)
                {
                    $cir_name[]=$this->employeedetails->getName($cir_list[$i]);
                }
                $name_cr=implode(",  ",$cir_name);
                $edit_link="";
                $uniq_slno_sub=$this->utilities->getConditionData(array('table'=>'vnv_sub',
                                            'field'=>'slno','required_field'=>'slno'
                                            ,'condition'=>' and `uniq_slno`="'.$vnv_list->uniq_slno.'" '));
                $edit_link="<a href='".base_url()."index.php/vnvmodule/vnv_ucp_edit/".urlencode(base64_encode($vnv_list->uniq_slno))."/".urlencode(base64_encode($uniq_slno_sub))."'>Edit</a>";

                $list_display.="<tr>";

                if($vnv_list->fieldtest == 'FT'){
                    $list_display.="<td>FT-$vnv_list->uniq_slno<br>
                    $edit_link
                    </td>"; }else{
                    $list_display.="<td>SR-$vnv_list->uniq_slno<br>
                    $edit_link
                    </td>"; }

                $list_display.="<td>$projectname</td><td>$vnv_list->specification_no</td><td>$vnv_list->mod_name</td>
                                <td>$vnv_list->version</td><td>$vnv_atta</td><td>$vnv_list->std_path</td><td>$vnv_list->rel_note</td><td>$vnv_list->rel_date</td>
                                <td style='font-size:10px;'>".$this->employeedetails->getName($vnv_list->rel_by)."</td><td style='font-size:10px;'>$name_cr</td>
                                <!--<td>$vnv_list->sub_type</td>
                                <td>$vnv_list->card_name</td><td>$vnv_list->ic_name</td><td>$vnv_list->prog_interface</td>
                                <td>$vnv_list->prog_tool</td><td>$vnv_list->clr_buffer</td><td>$vnv_list->eff_from</td>
                                <td>$vnv_list->type_loco</td>-->";
                $list_display.="</tr>";
                $i++;
            }
        }
        $nav_tools['list_display']=$list_display;
        $rolename=$this->employeedetails->getRoleName($this->session->userdata("user_id"));
        if($this->session->userdata("user_id")!="" || $rolename!=''){
            $this->load->view('inbox/vnv_hod_list',$nav_tools);
        }
        else{
                $this->load->view('error');
        }
        $this->load->view('footer');
    }
}
?>
