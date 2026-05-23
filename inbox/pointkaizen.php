<?php

class Pointkaizen extends CI_Controller
{
      public function __construct() {
        parent::__construct();
//        $this->load->model('inbox/employeedetails',"",true);
//        $this->load->model('suggestionmodel');
//        $this->load->helper(array('form'));
//        $this->load->library('session');
//        $this->load->library('navigationmenu');
//        $this->load->library('javascript');
//        $this->load->library('pagination');
//        $this->load->library('table');
//        $this->load->library('utilities');
//        $this->load->library('dbtables');
//        $this->load->model('inbox/pointkaizendetails',"",true);
//        $this->load->library('employeehistory');
//        $this->load->library('upload');

          $this->load->model('inbox/employeedetails',"",true);
          $this->load->library('utilities');
          $this->load->library('form_validation');
          $this->load->library('navigationmenu');
          $this->load->model('inbox/header_model');
          $this->load->model('inbox/pointkaizendetails',"",true);
          $this->load->library('session');
          $this->load->model('suggestionmodel');

    }
public function index(){
     $user_id=$this->session->userdata("user_id");
    $role=$this->employeedetails->getAssRole($user_id);

if($role=='HOD'||$role=='HEAD'||$role=='MD'||$role=='DR'){
     $this->gethodlist();
}else{
    $this->getrmlist();
}

}
    function getrmlist(){
        
        $data['title']="Suggestion Approval";
        $data['empcode']=$this->session->userdata("user_id");
        $data['employeedetails']=$this->employeedetails->getEmployeeName($this->session->userdata("user_id"));
        $data['empDept']=  $this->employeedetails->getDept($this->session->userdata("user_id"));
        $data['navigationmenu']=$this->navigationmenu->navigationTabs();

        $this->load->view('header',$data);

//        $titleData['titleDisplay']="This page is used to approve suggestion";
        $titleData['title']="Suggestion Approval";
        $this->load->view('title',$titleData);

        $sees=$this->uri->segment(4);
        $expl=@explode("_",$sees);
        //echo @$expl[0];
        $getSessVal=$this->employeedetails->getEmpcodeFromMd5(@$expl[1]);
        if($getSessVal!='0'){
        $this->session->set_userdata("user_id",$getSessVal);
        $nav_tools['navigation_tabs']="";
        $nav_tools['empc']=$getSessVal;
        $nav_tools['sess']=$sees;
        $nav_tools['prcs_resp']="<option value=''>--SELECT--</option>";
        $employee=$this->suggestionmodel->getPrcsResp();
        foreach($employee as $emp)
        {
            $nav_tools['prcs_resp'].="<option value='".$emp->empcode."'>".$this->employeedetails->getName($emp->empcode)."</option>";
        }
//		$rm=$this->session->userdata('user_id');
//$rm=901109;
//        $rm=$this->session->userdata("user_id");
        $rm=$getSessVal;
		//echo $rm;
        $query=$this->pointkaizendetails->getrmlist(array('rm'=>$rm));

        //print_r($query);
        //exit;


        $tr='';$i=1;
        foreach($query as $row)
        {
            $impr=$this->pointkaizendetails->getImprovementsFields();
            $imp='';
            $qtyValue='';
            $checkedImp='';

            foreach($impr as $imp_row)
            {
                $qtyValue=explode(",",$row->qnt);

		if((in_array($imp_row->sgtn_qntfcn_no,$qtyValue)==1))
		{
                    $checkedImp='checked="checked"';

                    //$imp.='<input type="checkbox" '.$checkedImp.' disabled="disabled" name="qnt'.$imp_row->sgtn_qntfcn_no.'" id="qnt'.$imp_row->sgtn_qntfcn_no.'"  value="'.$imp_row->sgtn_qntfcn_no.'">&nbsp;&nbsp;'.$imp_row->sgtn_qntfcn_name.'&nbsp;&nbsp;<br>';
                    $imp.='&nbsp;&nbsp;'.$imp_row->sgtn_qntfcn_name.'&nbsp;&nbsp;<br>';
		}else{$checkedImp='';}
            }

       // $nav_tools['qnt']=$imp;
            $edit="<a href='".base_url()."index.php/inbox/pointkaizen/getrmlistedit/".$row->slno."/$sees'>Edit</a>";
            if($row->under_rm==2){
                $edit="";
            }

            $tr.="<tr>
                <td>".$i."<br>".$edit."</td>
                    <td>".$row->kss_dept_slno."</td>
                        <td>".$row->empcode."</td>
                            <td>".$this->employeedetails->getName($row->empcode)."</td>
                                <td>".$this->employeedetails->getDeptName($row->dept)."</td>
                  <!--  <td>".$this->pointkaizendetails->getProjectName($row->prjct)."</td>-->
                                        <td>".$imp."</td>
                                            <td><textarea class='fontcolor_div' readonly onfocus='textareaAdjust(this)'>".$row->kss_them."</textarea></td>
                                                <td><textarea class='fontcolor_div' readonly onfocus='textareaAdjust(this)'>".$row->desc."</textarea></td>
<!--                                                    <td>".$row->benifits."</td>
                                                        <td>".$row->intan_benefits."</td>-->
														<td>".$this->pointkaizendetails->getAcceptenceStatus(array('slno'=>$row->slno))."&nbsp;</td>
														<td>".$this->pointkaizendetails->getImplementationStatus(array('slno'=>$row->slno))."&nbsp;</td>
                                                            </tr>";
            $i++;
        }
        //pointkaizen_rm_list
		//suggestion_deptlist
        $nav_tools['count']=$i-1;
        $nav_tools['tbody']=$tr;

        //$this->load->view("pointkaizen_rm_list",$nav_tools);
           $this->load->view('inbox/pointkaizen_rm_list',$nav_tools);
        }else{
            redirect(base_url());
        }
        $this->load->view('footer');



        
    }

      function getrmlistedit()
    {
        $data['title']="Suggestion Entry";
        $data['empcode']=$this->session->userdata("user_id");
        $data['employeedetails']=$this->employeedetails->getEmployeeName($this->session->userdata("user_id"));
        $data['empDept']=  $this->employeedetails->getDept($this->session->userdata("user_id"));
        $data['navigationmenu']=$this->navigationmenu->navigationTabs();

        $this->load->view('header',$data);

//        $titleData['titleDisplay']="This page is used to entry employee suggestion";
        $titleData['title']="Suggestion Entry";
        $this->load->view('title',$titleData);

        $slno=$this->uri->segment(4);
        $pkdatalist=$this->pointkaizendetails->getPointKainzenData(array('slno'=>$slno));
        $nav_tools['kaizen_no']=$this->pointkaizendetails->getKaizenNo(array('slno'=>$slno));

        $sees=$this->uri->segment(5);
        $expl=@explode("_",$sees);
        //echo @$expl[0];
        $getSessVal=$this->employeedetails->getEmpcodeFromMd5(@$expl[1]);
        if($getSessVal!='0'){
            $this->session->set_userdata("user_id",$getSessVal);
            $nav_tools['empc']=$getSessVal;
            $nav_tools['sess']=$sees;
            foreach($pkdatalist as $pkdata);
            $nav_tools['empcode']=$pkdata->empcode;
            $nav_tools['ntry_date']=$pkdata->ntry_date;
            $nav_tools['kss_them']=$pkdata->kss_them;
            $nav_tools['benifits']=$pkdata->benifits;
            $nav_tools['intan_benefits']=$pkdata->intan_benefits;
            $nav_tools['desc']=$pkdata->desc;
            $nav_tools['sugg_improvement']=$pkdata->sugg_improvement;
            $nav_tools['attachment']="<a href='".base_url()."index.php/pointkaizen/downloadfile/".$slno."'>".$pkdata->attachment."</a>";
            $nav_tools['rm_sts']=$pkdata->rm_sts;
            $nav_tools['rm']=$pkdata->rm;
            $nav_tools['hod']=$pkdata->hod;
            $nav_tools['rm_comments']=$pkdata->rm_comments;
            $nav_tools['rm_impl_resp']=$pkdata->rm_impl_resp;
            $nav_tools['rm_impl_sts']=$pkdata->rm_impl_sts;
            $nav_tools['rm_impl_details']=$pkdata->rm_impl_details;
			 $nav_tools['project_type']=$pkdata->project_type;
            $nav_tools['rm_target_date']=$this->utilities->getDateFormat($pkdata->rm_target_date,"-","-");

            $nav_tools['hod_sts']=$pkdata->hod_sts;
            if($pkdata->hod_comments!='0'){
                $nav_tools['hod_comments']=$pkdata->hod_comments;
            }else{
                $nav_tools['hod_comments']='';
            }
            $nav_tools['hod_impl_resp']=$pkdata->hod_impl_resp;
            $nav_tools['hod_target_date']=$this->utilities->getDateFormat($pkdata->hod_target_date,"-","-");

            $nav_tools['navigation_tabs']="";
            $nav_tools['prjct']=  $this->utilities->selectionBox(
                array('select_name'=>'prjct',
                    'select_id'=>'prjct',
                    'select_width'=>150,
                    'select_size'=>3,
                    'select_multiple'=>false,
                    'tables'=>array(0=>'projects'),
                    'table_fields'=>array(array('projects','project_no'),
                        array('projects','project')),
                    'default_condition'=>'projects.project<>""',
                    'condition'=>" and `ecm_sts`=\"ECM\"",
                    'order_by'=>array(array('projects','project','ASC')),
                    'search'=>false,
                    'search_fields'=>'',
                    'selected_value'=>$pkdata->prjct,
                    'debug'=>false));//prcs_resp   getName
            $nav_tools['usr_ntry_date']=  $this->utilities->getDateTextField('usr_ntry_date','');
            $nav_tools['prcs_resp']="<option value=''>--SELECT--</option>";
            $employee=$this->suggestionmodel->getPrcsResp();
            foreach($employee as $emp)
            {
                $nav_tools['prcs_resp'].="<option value='".$emp->empcode."'>".$this->employeedetails->getName($emp->empcode)."</option>";
            }
            $nav_tools['name1']=$this->employeedetails->getName($pkdata->empcode);
            $nav_tools['dept']=  $this->employeedetails->getDept($pkdata->empcode);
            $nav_tools['dsgn']=$this->employeedetails->getDesignation($pkdata->empcode);
            $nav_tools['repto']=$this->employeedetails->getName($this->employeedetails->getMgrId($pkdata->empcode));

            $nav_tools['impltd_by']=  $this->utilities->selectionBox(
                array('select_name'=>'impltd_by',
                    'select_id'=>'impltd_by',
                    'select_width'=>150,
                    'select_size'=>3,
                    'select_multiple'=>false,
                    'tables'=>array(0=>'user_master'),
                    'table_fields'=>array(array('user_master','empcode'),
                      array('user_master','empname')),
                    'default_condition'=>'user_master.empcode<>0',
                    'condition'=>" and active_name=\"A\" and `crnt_sts`=\"1\"",
                    'order_by'=>array(array('user_master','empname','ASC')),
                    'search'=>true,
                    'search_fields'=>array(array('user_master','empcode'),array('user_master','empname')),
                    'selected_value'=>''));
            $impr=$this->pointkaizendetails->getImprovementsFields();
            $imp='';
            $qtyValue='';
            $checkedImp='';

            foreach($impr as $imp_row)
            {
                $qtyValue=explode(",",$pkdata->qnt);
                if((in_array($imp_row->sgtn_qntfcn_no,$qtyValue)==1))
                {
                    $checkedImp='checked="checked"';
                }else{$checkedImp='';}
                $imp.='<input type="checkbox" '.$checkedImp.' name="qnt'.$imp_row->sgtn_qntfcn_no.'" id="qnt'.$imp_row->sgtn_qntfcn_no.'"  value="'.$imp_row->sgtn_qntfcn_no.'">&nbsp;&nbsp;'.$imp_row->sgtn_qntfcn_name.'&nbsp;&nbsp;';
            }

            $nav_tools['qnt']=$imp;


            $this->load->view("inbox/pointkaizen_rm_edit",$nav_tools);
        }else{
            $this->getrmlist();
        }
        $this->load->view('footer');
    }

      function rmupdate()
    {
          //print_r($_POST);
          //exit;

        $qnt_rows=$this->pointkaizendetails->getImprovementsFields();
        $i=1;$qnt_bnft='';
        foreach($qnt_rows as $qnt_rows)
        {
            if($this->input->post('qnt'.$i)!="")
            {
                $qnt_bnft.=$this->input->post('qnt'.$i).",";
            }else{
                $qnt_bnft.="0,";
            }
            $i++;
        }

      //  $report_to=$this->employeedetails->getAssRole($this->employeedetails->getHodCode($this->input->post('empcode1')));

        $rm=$this->employeehistory->getMgrId($this->input->post('empcode1'));

        $production_type=$this->employeehistory->getProductionType(
                $this->employeehistory->getDeptCode($this->input->post('empcode1')),
                array('location'=>$this->employeedetails->getLocationCode($this->input->post('empcode1'))));

        if($this->input->post('rm_impl_resp')=="HoD"){
            $under_hod=array('under_rm'=>2,'under_hod'=>4);
            $this->pointkaizendetails->rmupdate(array('data'=>$under_hod));
        }else if($this->input->post('rm_impl_sts')=="COMP"){
            $under_hod=array('under_rm'=>2,'under_hod'=>4);
            $this->pointkaizendetails->rmupdate(array('data'=>$under_hod));
        }else if($this->input->post('rm_sts')=="2"){
            $under_hod=array('under_hod'=>0,'under_rm'=>3);
            $this->pointkaizendetails->rmupdate(array('data'=>$under_hod));
        }else if($this->input->post('rm_sts')=="1" && $this->input->post('rm_impl_resp')=="RM" && $this->input->post('rm_impl_sts')!="ABOR"){
            $under_hod=array('under_hod'=>4);
            $this->pointkaizendetails->rmupdate(array('data'=>$under_hod));
        }else if($this->input->post('rm_sts')=="1" && $this->input->post('rm_impl_resp')=="RM" && $this->input->post('rm_impl_sts')=="ABOR"){
            $under_hod=array('under_hod'=>0,'under_rm'=>3);
            $this->pointkaizendetails->rmupdate(array('data'=>$under_hod));
        }
        $data=array(
            'kss_them'=>$this->input->post('kss_them'),
            'benifits'=>$this->input->post('benifits'),
            'intan_benefits'=>$this->input->post('intan_benefits'),
            'desc'=>$this->input->post('desc'),
            'sugg_improvement'=>$this->input->post('sugg_improvement'),
            'prjct'=>$this->input->post('prjct'),
            'qnt'=>$qnt_bnft,
            'rm_sts'=>$this->input->post('rm_sts'),
            'rm_comments'=>$this->input->post('rm_comments'),
            'rm_impl_resp'=>$this->input->post('rm_impl_resp'),
            'rm_ntry_date'=>date('Y-m-d'),
            /*'rm_target_date'=>$this->utilities->getDateFormat($this->input->post('rm_target_date'),"-","-"),*/
            'rm_impl_details'=>$this->input->post('rm_impl_details'),
            'rm_impl_sts'=>$this->input->post('rm_impl_sts'),
            'hod_sts'=>$this->input->post('hod_sts'),
            'hod_comments'=>$this->input->post('hod_comments'),
            'hod_impl_resp'=>$this->input->post('hod_impl_resp'),
			'project_type'=>$this->input->post('project_type'),
            'hod_ntry_date'=>date('Y-m-d'),
            'hod_target_date'=>$this->utilities->getDateFormat($this->input->post('hod_target_date'),"-","-")
            );

        $query=$this->pointkaizendetails->rmupdate(array('data'=>$data));
//$slno=$this->uri->segment(3);
//echo $this->input->post('sess');
//exit;
        if($query>0)
        {
            $mailTO='';
            $status='';
            $link='';
            $body_impl='';
            if($this->input->post('rm_sts')==1){
                $mailTO=$this->pointkaizendetails->getHoDCode(array('slno'=>$query));
                $sesion_id="sess_".$this->employeedetails->getEmpmd5(array('empcode'=>$mailTO));
                $click=base_url()."index.php/pointkaizen/gethodlist/".$sesion_id."/session";

                $link.='<br><br>Please <a href="'.$click.'">Click</a> for your action.';
                $status='Accepted';
                if($this->input->post('rm_impl_sts')!=''){
                    $imp_sts='';
                    if($this->input->post('rm_impl_sts')=="TOSTART"){
                        $imp_sts='Yet to Start';
                    }else if($this->input->post('rm_impl_sts')=="INPR"){
                        $imp_sts='In Process';
                    }else if($this->input->post('rm_impl_sts')=="COMP"){
                        $imp_sts='Completed';
                    }else if($this->input->post('rm_impl_sts')=="ABOR"){
                        $mailTO=$this->input->post('empcode1');
                        $imp_sts='Aborted';
                    }
                    $body_impl=' and implementation status is '.$imp_sts;
                }
            }elseif($this->input->post('rm_sts')==2){
		$mailTO=$this->input->post('empcode1');
		$link="with following reason.<br>".$this->input->post('rm_comments');
		$status='Rejected';
            }

            //$empcode=$this->session->userdata('user_id');
            $empcode=$this->input->post('empc');
            $from=$this->employeedetails->getMailId($empcode);
            $to=$this->employeedetails->getMailId($mailTO);
            if(base_url()=="http://192.168.0.27/rewamp/"){
                $to=$this->employeedetails->getMailId(903916);
            }else{
                $to=$this->employeedetails->getMailId($mailTO);
            }
            $deptslno='';
            $deptslno= $this->pointkaizendetails->getKaizenNo(array('slno'=>$query));

            $cc='';
            $bcc='';
            $bcc='';
            $subject='';
            $subject='Suggestion '.$status.'-'.$deptslno;

            $body='';
            $body.='<html><body bgcolor="#CDCD9C" >';
            $body.='<i>Dear Associate</i><br /></br>';
            $body.='I have '.$status.'  Suggestion.<br>'.$body_impl;
            $body.=$link;
            $body.='<br><br>Regards,<br>';
            $body.='<em>'.$this->employeedetails->getName($empcode).'</em>';
            $body.='</body></html>';

            if(base_url()=="http://192.168.0.27/rewamp/"){
        $from=$this->employeedetails->getMailId($user_id);
        $to=$this->employeedetails->getMailId('903916');
        $cc="";
        $bcc="";
        }

            $mailArray=array('from'=>$from,
                'to'=>$to,'cc'=>$cc,'bcc'=>$bcc,'subject'=>$subject,
                'body'=>$body);


            /************  mail activate **********************************************/
            if(($this->input->post('rm_sts')==1 && $this->input->post('rm_impl_sts')=='COMP')
                    ||($this->input->post('rm_sts')==1 && $this->input->post('rm_impl_resp')=='HoD')
                    ||($this->input->post('rm_sts')==1 && $this->input->post('rm_impl_sts')=='ABOR')
                    ||$this->input->post('rm_sts')==2){
            $this->utilities->sendingmail($mailArray);

                    }

            unset($to,$cc,$bcc,$subject,$body,$click);

            redirect('inbox/pointkaizen/getrmlist/'.$this->input->post('sess').'/'.$query);
        }else{
             $this->getrmlist();
        }
    }

 function gethodlist()
    {
  
        $data['title']="Suggestion Approval";
        $data['empcode']=$this->session->userdata("user_id");
        $data['employeedetails']=$this->employeedetails->getEmployeeName($this->session->userdata("user_id"));
        $data['empDept']=  $this->employeedetails->getDept($this->session->userdata("user_id"));
        $data['navigationmenu']=$this->navigationmenu->navigationTabs();

        $this->load->view('header',$data);

        $titleData['title']="Suggestion Approval";
        $this->load->view('title',$titleData);

        $sees=$this->uri->segment(4);
        $expl=@explode("_",$sees);
        //echo @$expl[0];
        $getSessVal=$this->employeedetails->getEmpcodeFromMd5(@$expl[1]);
        if($getSessVal!='0'){
            $this->session->set_userdata("user_id",$getSessVal);
            $nav_tools['empc']=$getSessVal;
            $nav_tools['sess']=$sees;

        $nav_tools['navigation_tabs']="";
        $nav_tools['prcs_resp']="<option value=''>--SELECT--</option>";
        $employee=$this->suggestionmodel->getPrcsResp();
        foreach($employee as $emp)
        {
            $nav_tools['prcs_resp'].="<option value='".$emp->empcode."'>".$this->employeedetails->getName($emp->empcode)."</option>";
        }

        $hod=$data['empcode'];
        $query=$this->pointkaizendetails->gethodlist(array('hod'=>$hod));
        $tr='';$i=1;
        foreach($query as $row)
        {
            $impr=$this->pointkaizendetails->getImprovementsFields();
            $imp='';
            $qtyValue='';
            $checkedImp='';
            foreach($impr as $imp_row)
            {
                $qtyValue=explode(",",$row->qnt);

		if((in_array($imp_row->sgtn_qntfcn_no,$qtyValue)==1))
		{
                    $checkedImp='checked="checked"';

                    //$imp.='<input type="checkbox" '.$checkedImp.' disabled="disabled" name="qnt'.$imp_row->sgtn_qntfcn_no.'" id="qnt'.$imp_row->sgtn_qntfcn_no.'"  value="'.$imp_row->sgtn_qntfcn_no.'">&nbsp;&nbsp;'.$imp_row->sgtn_qntfcn_name.'&nbsp;&nbsp;<br>';
                    $imp.='&nbsp;&nbsp;'.$imp_row->sgtn_qntfcn_name.'&nbsp;&nbsp;<br>';
		}else{$checkedImp='';}
            }

//            $edit="<a href='".base_url()."/index.php/inbox/pointkaizen/gethodlistedit/".$row->slno."/".$sees."'>Edit</a>";
            $edit="<a href='".base_url()."/index.php/pointkaizen/gethodlistedit/".urlencode(base64_encode($row->slno))."/".$sees."'>Edit</a>";
            if($row->under_hod==2){
                $edit="";
            }
            $tr.="<tr>
                <td>".$i."<br>".$edit."</td>
                <td>".$row->kss_dept_slno."</td>
                <td>".$row->empcode."</td>
                <td>".$this->employeedetails->getName($row->empcode)."</td>
                <td>".$this->employeedetails->getDeptName($row->dept)."</td>
<!--                 <td>".$this->pointkaizendetails->getProjectName($row->prjct)."&nbsp;</td>-->
				 <td>".$imp."</td>
                <td>".$row->kss_them."</td>
				<td>".$row->desc."</td>
<!--				<td>".$row->benifits."</td>
				<td>".$row->intan_benefits."</td>-->
				<td>".$this->pointkaizendetails->getAcceptenceStatus(array('slno'=>$row->slno))."&nbsp;</td>
                               <td>".$this->pointkaizendetails->getImplementationStatus(array('slno'=>$row->slno))."&nbsp;</td>


                </tr>";
            $i++;
        }
		//pointkaizen_rm_list
		//suggestion_deptlist
        $nav_tools['count']=$i-1;
        $nav_tools['tbody']=$tr;
        $this->load->view("inbox/pointkaizen_hod_list",$nav_tools);
        }else{
            $this->gethodlist();
        }
        $this->load->view('footer');
    }
 function gethodlistedit()
    {
        $data['title']="Suggestion Entry";
        $data['empcode']=$this->session->userdata("user_id");;
        $data['employeedetails']=$this->employeedetails->getEmployeeName($this->session->userdata("user_id"));
        $data['empDept']=  $this->employeedetails->getDept($this->session->userdata("user_id"));
        $data['navigationmenu']=$this->navigationmenu->navigationTabs();

        $this->load->view('header',$data);
        $titleData['title']="Suggestion Entry";
        $this->load->view('title',$titleData);
        $slno=$this->uri->segment(4);
        $pkdatalist=$this->pointkaizendetails->getPointKainzenData(array('slno'=>$slno));
        $nav_tools['kaizen_no']=$this->pointkaizendetails->getKaizenNo(array('slno'=>$slno));

        $sees=$this->uri->segment(5);
        $expl=@explode("_",$sees);
        $getSessVal=$this->employeedetails->getEmpcodeFromMd5(@$expl[1]);
        if($getSessVal!='0' || $getSessVal!=''){
            $this->session->set_userdata("user_id",$getSessVal);
            $nav_tools['empc']=$getSessVal;
            $nav_tools['sess']=$sees;
        foreach($pkdatalist as $pkdata);
        $nav_tools['empcode']=$pkdata->empcode;
        $nav_tools['ntry_date']=$this->utilities->getDateFormat($pkdata->ntry_date,"-","-");
        $nav_tools['kss_them']=$pkdata->kss_them;
        $nav_tools['benifits']=$pkdata->benifits;
        $nav_tools['intan_benefits']=$pkdata->intan_benefits;
        $nav_tools['desc']=$pkdata->desc;
        $nav_tools['rm_ntry_date']=$this->utilities->getDateFormat($pkdata->rm_ntry_date,"-","-");
        $nav_tools['sugg_improvement']=$pkdata->sugg_improvement;
        $nav_tools['attachment']="<a href='".base_url()."index.php/pointkaizen/downloadfile/".$slno."'>".$pkdata->attachment."</a>";
        $nav_tools['rm_sts']=$pkdata->rm_sts;
        $nav_tools['rm_comments']=$pkdata->rm_comments;
        $nav_tools['rm_impl_resp']=$pkdata->rm_impl_resp;
        $nav_tools['rm_target_date']=$this->utilities->getDateFormat($pkdata->rm_target_date,"-","-");
        $nav_tools['rm_impl_details']=$pkdata->rm_impl_details;
        $nav_tools['rm_impl_sts']=$pkdata->rm_impl_sts;

        $nav_tools['hod_sts']=$pkdata->hod_sts;
		  $nav_tools['project_type']=$pkdata->project_type;
        if($pkdata->hod_comments!='0'){
        $nav_tools['hod_comments']=$pkdata->hod_comments;
        }else{
            $nav_tools['hod_comments']='';
        }
        $nav_tools['hod_impl_resp']=$pkdata->hod_impl_resp;
        $nav_tools['hod_target_date']=$this->utilities->getDateFormat($pkdata->hod_target_date,"-","-");
        $nav_tools['hod_impl_sts']=$pkdata->hod_impl_sts;
        $nav_tools['hod_impl_details']=$pkdata->hod_impl_details;

        $nav_tools['navigation_tabs']="";
        $nav_tools['prjct']=  $this->utilities->selectionBox(
                array('select_name'=>'prjct',
                    'select_id'=>'prjct',
                    'select_width'=>150,
                    'select_size'=>3,
                    'select_multiple'=>false,
                    'tables'=>array(0=>'projects'),
                    'table_fields'=>array(array('projects','project_no'),
                      array('projects','project')),
                    'default_condition'=>'projects.project<>""',
                    'condition'=>" and `ecm_sts`=\"ECM\"",
                    'order_by'=>array(array('projects','project','ASC')),
                    'search'=>false,
                    'search_fields'=>'',
                    'selected_value'=>$pkdata->prjct,
                    'debug'=>false));
        $nav_tools['usr_ntry_date']=  $this->utilities->getDateTextField('usr_ntry_date','');
        $nav_tools['prcs_resp']="<option value=''>--SELECT--</option>";
        $employee=$this->suggestionmodel->getPrcsResp();
        foreach($employee as $emp)
        {
            $nav_tools['prcs_resp'].="<option value='".$emp->empcode."'>".$this->employeedetails->getName($emp->empcode)."</option>";
        }
        $nav_tools['name1']=$this->employeedetails->getName($pkdata->empcode);
        $nav_tools['dept']=  $this->employeedetails->getDept($pkdata->empcode);
        $nav_tools['dsgn']=$this->employeedetails->getDesignation($pkdata->empcode);
        $nav_tools['repto']=$this->employeedetails->getName($this->employeedetails->getMgrId($pkdata->empcode));

        $nav_tools['impltd_by']=  $this->utilities->selectionBox(
                array('select_name'=>'impltd_by',
                    'select_id'=>'impltd_by',
                    'select_width'=>150,
                    'select_size'=>3,
                    'select_multiple'=>false,
                    'tables'=>array(0=>'user_master'),
                    'table_fields'=>array(array('user_master','empcode'),
                      array('user_master','empname')),
                    'default_condition'=>'user_master.empcode<>0',
                    'condition'=>" and active_name=\"A\" and `crnt_sts`=\"1\"",
                    'order_by'=>array(array('user_master','empname','ASC')),
                    'search'=>true,
                    'search_fields'=>array(array('user_master','empcode'),array('user_master','empname')),
                    'selected_value'=>''));
        $impr=$this->pointkaizendetails->getImprovementsFields();
        $imp='';
        $qtyValue='';
        $checkedImp='';

        foreach($impr as $imp_row)
        {
            $qtyValue=explode(",",$pkdata->qnt);

            if((in_array($imp_row->sgtn_qntfcn_no,$qtyValue)==1))
            {
                $checkedImp='checked="checked"';
            }else{$checkedImp='';}

            $imp.='<input type="checkbox" '.$checkedImp.' name="qnt'.$imp_row->sgtn_qntfcn_no.'" id="qnt'.$imp_row->sgtn_qntfcn_no.'"  value="'.$imp_row->sgtn_qntfcn_no.'">&nbsp;&nbsp;'.$imp_row->sgtn_qntfcn_name.'&nbsp;&nbsp;';
        }

        $nav_tools['qnt']=$imp;


        $this->load->view("inbox/pointkaizen_hod_edit",$nav_tools);
        }else{
           $this->gethodlist();
        }
        $this->load->view('footer');
    }
    function hodupdate()
    {
        $qnt_rows=$this->pointkaizendetails->getImprovementsFields();
        $i=1;$qnt_bnft='';
        foreach($qnt_rows as $qnt_rows)
        {
            if($this->input->post('qnt'.$i)!=""){
                $qnt_bnft.=$this->input->post('qnt'.$i).",";
            }else{
                $qnt_bnft.="0,";
            }
            $i++;
        }

        $rm=$this->employeehistory->getMgrId($this->input->post('empcode1'));

        $production_type=$this->employeehistory->getProductionType(
                $this->employeehistory->getDeptCode($this->input->post('empcode1')),
                array('location'=>$this->employeedetails->getLocationCode($this->input->post('empcode1'))));

        //$under_lpo="";
        /*if($this->input->post('rm_impl_resp')=="HoD"){
            $under_hod=array('under_hod'=>4);
            $this->pointkaizendetails->rmupdate(array('data'=>$under_hod));
        }else if($this->input->post('rm_impl_sts')=="COMP"){
            $under_hod=array('under_hod'=>4);
            $this->pointkaizendetails->rmupdate(array('data'=>$under_hod));
        }else if($this->input->post('rm_sts')=="2"){
            $under_hod=array('under_hod'=>4);
            $this->pointkaizendetails->rmupdate(array('data'=>$under_hod));
        }
         */
        if($this->input->post('hod_sts')==2){
            $under_lpo=array('under_lpo'=>0,'under_hod'=>3,'under_rm'=>3);
            $this->pointkaizendetails->hodupdate(array('data'=>$under_lpo));
        }else if($this->input->post('hod_impl_sts')=="COMP"){
            $under_lpo=array('under_lpo'=>4,'under_hod'=>3,'under_rm'=>3);
            $this->pointkaizendetails->hodupdate(array('data'=>$under_lpo));
        }else if($this->input->post('hod_impl_resp')=="LPO"){
            $under_lpo=array('under_lpo'=>4,'under_hod'=>2);
            $this->pointkaizendetails->hodupdate(array('data'=>$under_lpo));
        }else if($this->input->post('hod_sts')=="2"){
            $under_lpo=array('under_lpo'=>4,'under_hod'=>2);
            $this->pointkaizendetails->hodupdate(array('data'=>$under_lpo));
        }else if($this->input->post('type')!=''){
            $under_lpo=array('under_lpo'=>4,'under_hod'=>3,'under_rm'=>3);
            $this->pointkaizendetails->hodupdate(array('data'=>$under_lpo));
        }else if($this->input->post('hod_impl_sts')=="ABOR"){
            $under_lpo=array('under_lpo'=>0,'under_hod'=>3,'under_rm'=>3);
            $this->pointkaizendetails->rmupdate(array('data'=>$under_lpo));
        }
        $data=array(
            /*'kss_them'=>$this->input->post('kss_them'),
            'benifits'=>$this->input->post('benifits'),
            'intan_benefits'=>$this->input->post('intan_benefits'),
            'desc'=>$this->input->post('desc'),
            'sugg_improvement'=>$this->input->post('sugg_improvement'),
            'prjct'=>$this->input->post('prjct'),
            'qnt'=>$qnt_bnft,*/
            /*'rm_sts'=>$this->input->post('rm_sts'),
            'rm_comments'=>$this->input->post('rm_comments'),
            'rm_impl_resp'=>$this->input->post('rm_impl_resp'),
            'rm_ntry_date'=>date('Y-m-d'),
            'rm_target_date'=>$this->utilities->getDateFormat($this->input->post('rm_target_date'),"-","-"),*/
            'hod_sts'=>$this->input->post('hod_sts'),
            'hod_comments'=>$this->input->post('hod_comments'),
            'hod_impl_resp'=>$this->input->post('hod_impl_resp'),
            'lpo_impl_resp'=>$this->input->post('hod_impl_resp'),
            'hod_impl_details'=>$this->input->post('hod_impl_details'),
            'hod_impl_sts'=>$this->input->post('hod_impl_sts'),
            'type'=>$this->input->post('type'),
            'hod_level_no'=>$this->input->post('hod_level_no'),
            'level_no'=>$this->input->post('hod_level_no'),
            'horizental_deployement'=>$this->input->post('horizental_deployement'),
			'project_type'=>$this->input->post('project_type'),
            'hod_ntry_date'=>date('Y-m-d'),
            'hod_target_date'=>$this->utilities->getDateFormat($this->input->post('hod_target_date'),"-","-")
            );
	$query=$this->pointkaizendetails->hodupdate(array('data'=>$data));
        if($query>0){
            $mailTO='';
            $status='';
            $link='';
            if($this->input->post('hod_sts')==1){
                $mailTO=$this->pointkaizendetails->getHoDCode(array('slno'=>$query));
		$sesion_id="sess_".$this->employeedetails->getEmpmd5(array('empcode'=>$mailTO));
		$sesion_value="sess=".$this->employeedetails->getEmpmd5(array('empcode'=>$mailTO));

		$click=base_url()."index.php/pointkaizen/getlpolist/".$sesion_id."/session/?".$sesion_value;
                $link.='<br><br>Please <a href="'.$click.'">Click</a> for your action.';
                //$link="with following reason.<br>".$this->input->post('hod_comments');
                $status='Accepted';
            }elseif($this->input->post('hod_sts')==2){
		$mailTO=$this->input->post('empcode1');
		$link="with following reason.<br>".$this->input->post('hod_comments');
		$status='Rejected';
            }
            $empcode=$this->input->post('empc');
            $from=$this->employeedetails->getMailId($empcode);
            if(base_url()=="http://192.168.0.27/rewamp/"){
                $to=$this->employeedetails->getMailId(903916).','.$this->employeedetails->getMailId(903916);
            }else{
                $to=$this->employeedetails->getMailId($this->input->post('empcode1'));
            }

            $deptslno='';
            $deptslno= $this->pointkaizendetails->getKaizenNo(array('slno'=>$query));
            $cc='';
            $bcc='';
            $bcc='';
            $subject='';
            $subject='Suggestion HoD '.$status.'-'.$deptslno;

            $body='';
            $body.='<html><body bgcolor="#CDCD9C" >';
            $body.='<i>Dear Associate</i><br /></br>';
            $body.='I have '.$status.'  Suggestion.<br>';


            $body.=$link;
            $body.='<br><br>Regards,<br>';
            $body.='<em>'.$this->employeedetails->getName($empcode).'</em>';
            $body.='</body></html>';
            $mailArray=array('from'=>$from,
                'to'=>$to,'cc'=>$cc,'bcc'=>$bcc,'subject'=>$subject,
                'body'=>$body);

            /************  mail activate **********************************************/
            if($this->input->post('hod_sts')==2
                  ||  ($this->input->post('hod_sts')==1 && $this->input->post('hod_level_no')!='')
                    ||  ($this->input->post('hod_sts')==1 && $this->input->post('hod_impl_sts')=='COMP')
                    ||  ($this->input->post('hod_sts')==1 && $this->input->post('hod_impl_resp')=='LPO')){
                $this->utilities->sendingmail($mailArray);
            }

            unset($to,$cc,$bcc,$subject,$body,$click);
            redirect('inbox/pointkaizen/gethodlist/'.$this->input->post('sess').'/'.$query);
        }else{
            $this->gethodlist();
        }
    }

}
?>
