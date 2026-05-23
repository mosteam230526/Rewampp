<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Kaizen extends CI_Controller {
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
          $this->load->model('inbox/kaizendetails',"",true);
          $this->load->library('utilities');
          $this->load->library('form_validation');
          $this->load->library('navigationmenu');
          $this->load->model('inbox/header_model');
//         if (!$this->session->userdata('is_admin_login')) {
//            redirect('admin/home');
//        }
    }

    public function index() {

   $user_id=$this->session->userdata("user_id");
    $role=$this->employeedetails->getAssRole($user_id);
if($role!='GL'&& $role!='TM'){
          $data['title']="Kaizen";
           $data['empcode']=$this->session->userdata("user_id");
        $data['employeedetails']=$this->employeedetails->getEmployeeName($this->session->userdata("user_id"));
       $data['navigationmenu']=$this->navigationmenu->navigationTabs();
        $deptcode=$this->employeedetails->getDeptCode($user_id);
        $titleData['title']="kaizen";
        if($user_id==903916){
            $dept="";
            //$dept=" and ksn.`hod`='900029'";
        }else{
            $dept=" and ksn.`hod`='".$user_id."'";
        }

        $order=" order by um.`empname`";

        $fqry=" and ksn.`hod_aprl_sts`='0' ".$dept;
        //echo "select ksn.* from `kss_ntry` ksn,`user_master` um where um.`empcode`=ksn.`empcode` and ksn.`slno`<>'0' ".$fqry.$order;
        $query=$this->db->query("select ksn.* from `kss_ntry` ksn,`user_master` um where um.`empcode`=ksn.`empcode` and ksn.`slno`<>'0' and ksn.`ntry_date`>'2015-12-31' ".$fqry.$order);
        $arr['kaizen_hod_approval'] = $query->result_array();
       //print_r($arr['kaizen_hod_approval']);

         $arr['records']=@count($arr['kaizen_hod_approval']);

         $this->load->view('header',$data);
         $this->load->view('title',$titleData);
        //$this->load->view('inbox/kaizenManageCMS',$arr);
         $this->load->view('inbox/kaizen_hod_list',$arr);
         $this->load->view('footer');
}
if($role=='GL'){

     $data['title']="Kaizen";
        $data['empcode']=$this->session->userdata("user_id");
        $data['employeedetails']=$this->employeedetails->getEmployeeName($this->session->userdata("user_id"));
       $data['navigationmenu']=$this->navigationmenu->navigationTabs();
        $titleData['title']="kaizen";
        $query=$this->kaizendetails->getGLListApproval();

        $i=1;
                           $tr='';
                  foreach($query as $row)
        {
            $categoryAdd='';$prodType='';
            if($row->production_type=="M"){
                $prodType="Manufacturing";
                $categoryAdd='';
            }elseif($row->production_type=="N"){
                $prodType="Non-Manufacturing";
                $categoryAdd="<input type='radio' onclick='remmanditory(".$i.")' name='gl_sts".$i."' value='2' title='Rs.100/-' onclick='removeTextarea(".$i.")' />Level-2<br>";
            }

            $qt='';
            $qnt=explode(",",$row->qnt);
            $qnt_qry=$this->kaizendetails->getImprovementsFields();
            foreach($qnt_qry as $qnt_row)
            {
                for($q=0;$q<count($qnt);$q++)
                {
                    if($qnt_row->sgtn_qntfcn_no==$qnt[$q]){
                        $qt.=$qnt_row->sgtn_qntfcn_nick_name.",";
                    }
                }
            }
            $beforeImage=$this->kaizendetails->getImage($row->slno,'B');
            $afterImage=$this->kaizendetails->getImage($row->slno,'A');
            $imageB="";$imageA="";
            if($beforeImage!=''){
                $imageB="<a href='".base_url()."index.php/kaizen/downloadfile/".$row->slno."/B'>$beforeImage</a>";
            }
            if($afterImage!=''){
                $imageA="<a href='".base_url()."index.php/kaizen/downloadfile/".$row->slno."/A'>$afterImage</a>";
            }

            $dept="<font color='green'>".$this->employeedetails->getDeptName($row->dept)."-".$row->kss_dept_slno."</font>";

            $radio="<input type='radio' name='gl_sts".$i."' id='gl_sts".$i."' value='1' onclick='remmanditory(".$i.")' title='Rs.25/-'>Level-1
                   ".$categoryAdd."
                    <input type='radio' name='gl_sts".$i."' id='gl_sts".$i."' value='3' onclick='remmanditory(".$i.")' title='Goes to HoD List'>HoD Approval
                    <input type='radio' name='gl_sts".$i."' id='levelreject".$i."' onclick='getmanditory(".$i.")' value='6' title=''>Gl-Reject<br>
                    <textarea  name='txtGLComment".$i."' style='width:100px;height:25px;'  id='txtGLComment".$i."' style='' title='Reason for Rejection'></textarea>
                    <!--<input type='radio' name='gl_sts".$i."' id='gl_sts".$i."' value='7' title='No money but kaizen is added'>Not Applicable<br>-->";
            $col='';
            if($row->level_no=='1'){
                $col='#FFEBCD';
            }

            $prjct="";
            $pro_arr=@explode(",",$row->prjct);
            for($pro=0;$pro<count($pro_arr);$pro++)
            {
                $prjct.=$this->kaizendetails->getProjectName($pro_arr[$pro])."<br>";
            }
            $tr.="<tr class='valtr' style='background-color:".$col."'>
                <td>
                  ".$row->empcode."<input type='hidden' name='kss_slno".$i."' id='kss_slno".$i."' value='".$row->slno."'>
                   <!--<a href='".base_url()."/index.php/kaizen/kaizenGLEdit/".$row->slno."'>Edit</a>-->
                </td>
                <td>".$this->employeedetails->getName($row->empcode)."</td>
                <td>".$this->employeedetails->getDesignation($row->empcode)."</td>
                <td>".$prjct."&nbsp;".$row->project_any."</td>
                <td><textarea class='fontcolor_div' readonly onfocus='textareaAdjust(this)'>".$row->kss_them."
                     </textarea></td>
                <td>".$radio."</td>
               <!-- <td>".$row->current_problem."</td>
                <td>".$row->counter_measures."</td>
                <td>".$row->root_cause."</td>
                <td>".$row->benifits."</td>
                <td>".$row->intan_benefits."</td>
                <td>".$row->horiz_deploy."</td>
                <td>".$row->horizental_deployement_ext."</td>
                <td>".$row->standardization."</td>
                <td>".$qt."<br>".$imageB."<br>".$imageA."</td>
                <td>".$this->employeedetails->getName($row->impltd_by)."</td>
                <td>".$this->utilities->getDateFormat($row->impl_date,'-','-')."</td>
                <td>".$this->employeedetails->getName($row->createdby)."</td>
                <td>".$this->utilities->getDateFormat($row->ntry_date,'-','-')."</td>
                <td>".$prodType."</td>-->
                </tr>";

            $i++;
        }
        //echo $tr;
         $totalcount=$i-1;

        $arr['kaizen_gl_approval'] = $tr;
        $arr['totalcount'] = $totalcount;
       // print_r($query);
        //exit;

         $arr['records']=@count($query);



         $this->load->view('header',$data);
         $this->load->view('title',$titleData);
        $this->load->view('inbox/kaizen_gllist',$arr);
        //$this->load->view('footer');

       }

    }




    function kaizen_hod_approval()
    {
        //print_r($_POST);
       // exit;

        $query=$this->kaizendetails->updateHoDPending();
        if($query>0){
            $this->index();
        }else{
            $this->index();
        }
    }

    public function gllist() {


         $data['title']="Kaizen";
        $data['empcode']=$this->session->userdata("user_id");
        $data['employeedetails']=$this->employeedetails->getEmployeeName($this->session->userdata("user_id"));
       $data['navigationmenu']=$this->navigationmenu->navigationTabs();

        $arr['page'] = 'cms';
        $arr['kaizen_gl_approval']='';
        $user_id=$this->session->userdata("user_id");

        ///$qry ='Select * from tbl_cms'; // select data from db
        //$arr['cms'] = $this->db->query($qry)->result_array();


        $query=$this->kaizendetails->getGLListApproval();

        $i=1;
                           $tr='';
                  foreach($query as $row)
        {
            $categoryAdd='';$prodType='';
            if($row->production_type=="M"){
                $prodType="Manufacturing";
                $categoryAdd='';
            }elseif($row->production_type=="N"){
                $prodType="Non-Manufacturing";
                $categoryAdd="<input type='radio' onclick='remmanditory(".$i.")' name='gl_sts".$i."' value='2' title='Rs.100/-' onclick='removeTextarea(".$i.")' />Level-2<br>";
            }

            $qt='';
            $qnt=explode(",",$row->qnt);
            $qnt_qry=$this->kaizendetails->getImprovementsFields();
            foreach($qnt_qry as $qnt_row)
            {
                for($q=0;$q<count($qnt);$q++)
                {
                    if($qnt_row->sgtn_qntfcn_no==$qnt[$q]){
                        $qt.=$qnt_row->sgtn_qntfcn_nick_name.",";
                    }
                }
            }
            $beforeImage=$this->kaizendetails->getImage($row->slno,'B');
            $afterImage=$this->kaizendetails->getImage($row->slno,'A');
            $imageB="";$imageA="";
            if($beforeImage!=''){
                $imageB="<a href='".base_url()."index.php/kaizen/downloadfile/".$row->slno."/B'>$beforeImage</a>";
            }
            if($afterImage!=''){
                $imageA="<a href='".base_url()."index.php/kaizen/downloadfile/".$row->slno."/A'>$afterImage</a>";
            }

            $dept="<font color='green'>".$this->employeedetails->getDeptName($row->dept)."-".$row->kss_dept_slno."</font>";

            $radio="<input type='radio' name='gl_sts".$i."' id='gl_sts".$i."' value='1' onclick='remmanditory(".$i.")' title='Rs.25/-'>Level-1
                   ".$categoryAdd."
                    <input type='radio' name='gl_sts".$i."' id='gl_sts".$i."' value='3' onclick='remmanditory(".$i.")' title='Goes to HoD List'>HoD Approval
                    <input type='radio' name='gl_sts".$i."' id='levelreject".$i."' onclick='getmanditory(".$i.")' value='6' title=''>Gl-Reject<br>
                    <textarea  name='txtGLComment".$i."' style='width:100px;height:25px;'  id='txtGLComment".$i."' style='' title='Reason for Rejection'></textarea>
                    <!--<input type='radio' name='gl_sts".$i."' id='gl_sts".$i."' value='7' title='No money but kaizen is added'>Not Applicable<br>-->";
            $col='';
            if($row->level_no=='1'){
                $col='#FFEBCD';
            }

            $prjct="";
            $pro_arr=@explode(",",$row->prjct);
            for($pro=0;$pro<count($pro_arr);$pro++)
            {
                $prjct.=$this->kaizendetails->getProjectName($pro_arr[$pro])."<br>";
            }
            $tr.="<tr class='valtr' style='background-color:".$col."'>
                <td>
                  ".$row->empcode."<input type='hidden' name='kss_slno".$i."' id='kss_slno".$i."' value='".$row->slno."'>
                   <!--<a href='".base_url()."/index.php/kaizen/kaizenGLEdit/".$row->slno."'>Edit</a>-->
                </td>
                <td>".$this->employeedetails->getName($row->empcode)."</td>
                <td>".$this->employeedetails->getDesignation($row->empcode)."</td>
                <td>".$prjct."&nbsp;".$row->project_any."</td>
                <td><textarea class='fontcolor_div' readonly onfocus='textareaAdjust(this)'>".$row->kss_them."
                     </textarea></td>
                <td>".$radio."</td>
               <!-- <td>".$row->current_problem."</td>
                <td>".$row->counter_measures."</td>
                <td>".$row->root_cause."</td>
                <td>".$row->benifits."</td>
                <td>".$row->intan_benefits."</td>
                <td>".$row->horiz_deploy."</td>
                <td>".$row->horizental_deployement_ext."</td>
                <td>".$row->standardization."</td>
                <td>".$qt."<br>".$imageB."<br>".$imageA."</td>
                <td>".$this->employeedetails->getName($row->impltd_by)."</td>
                <td>".$this->utilities->getDateFormat($row->impl_date,'-','-')."</td>
                <td>".$this->employeedetails->getName($row->createdby)."</td>
                <td>".$this->utilities->getDateFormat($row->ntry_date,'-','-')."</td>
                <td>".$prodType."</td>-->
                </tr>";

            $i++;
        }
        //echo $tr;
         $totalcount=$i-1;

        $arr['kaizen_gl_approval'] = $tr;
        $arr['totalcount'] = $totalcount;
       // print_r($query);
        //exit;

         $arr['records']=@count($query);


        
         $this->load->view('header',$data);
        $this->load->view('inbox/kaizen_gllist',$arr);
        $this->load->view('footer');

    }

      function kaizen_gl_approval()
    {
          //print_r($_POST);
         // exit;

        $query=$this->kaizendetails->updateGlPending();
       // exit;
        if($query>0){
             redirect('inbox/kaizen/gllist/');
        }else{
            $this->index();
        }
    }

     function downloadfile()
    {
        $slno=$this->uri->segment(3);
        $type=$this->uri->segment(4);
        $file=$this->kaizendetails->getImage($slno,$type);

        $this->load->helper('download');
        $path=file_get_contents(getcwd().'/public/kaizen_images/'.$file);

        force_download($file,$path);
    }

}

/* End of file welcome.php */
/* Location: ./application/controllers/welcome.php */