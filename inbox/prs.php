<?php

/*
 * To change this template, choose Tools | Templates
 * and open the template in the editor.
 */

/**
 * Description of kanban_mat
 *
 * @author bg903916
 */
class prs extends CI_Controller
{
    //put your code here
    function __construct() 
    {
        parent::__construct();
//        $this->load->model('employeedetails',"",true);
//        $this->load->model('inbox/prs_master');
//        //$this->load->model('servicereportmodel');
//        $this->load->helper(array('form'));
//        $this->load->library('session');
//        $this->load->library('navigationmenu');
//        $this->load->library('javascript');
//        $this->load->library('pagination');
//        $this->load->library('table');
//        $this->load->library('utilities');        
//        $this->load->library('dbtables');
//        $this->load->library('upload');
//        $this->load->helper('file');
//        $this->load->helper('download');
          $this->load->model('employeedetails',"",true);
          $this->load->model('leavedetails',"",true);
          $this->load->model('inbox/prs_master',"",true);
          $this->load->library('utilities');
          $this->load->library('form_validation');
          $this->load->library('navigationmenu');
          $this->load->model('inbox/header_model');
          if(!$this->session->userdata("user_id")){
            redirect(base_url());
        }
    }
    
    function index()
    {
        $data['title']="PRS Creation";
        $data['empcode']=$this->session->userdata("user_id");
        $data['employeedetails']=$this->employeedetails->getEmployeeName($this->session->userdata("user_id"));
        $data['empDept']=  $this->employeedetails->getDept($this->session->userdata("user_id"));
        $data['navigationmenu']=$this->navigationmenu->navigationTabs();        
        $this->load->view('header',$data);
        
        $titleData['title']="PRS Creation";
        $this->load->view('title',$titleData);
        $nav_tools['tr']="";
        $nav_tools['empcode']=$this->session->userdata("user_id");//storage
        $nav_tools['empname']=$this->employeedetails->getName($this->session->userdata("user_id"));
        $nav_tools['empdept']=$this->employeedetails->getDept($this->session->userdata("user_id"));
        $dept=$this->employeedetails->getDeptCode($this->session->userdata("user_id"));
        $emp_list="<option value=''>--Select--</option>";
            $empnew=$this->prs_master->listemp($dept);
            foreach($empnew as $m)
            {
                $emp_list.="<option value='".$m->empcode."'>".$m->empname."</option>";
            }
        $nav_tools['project']=  $this->utilities->selectionBox(
                array('select_name'=>'project',
                    'select_id'=>'project',
                    'select_width'=>150,
                    'select_size'=>3,
                    'select_multiple'=>false,
                    'tables'=>array(0=>'projects'),
                    'table_fields'=>array(array('projects','project_no'),
                      array('projects','project')),
                    'default_condition'=>'projects.`delete1`="0" and projects.`ecm_sts`="ECM" ',
                    'condition'=>' ',
                    'order_by'=>array(array('projects','project','ASC')),
                    'search'=>false,
                    'search_fields'=>'',
                    'selected_value'=>$this->input->post('project'),
                    'debug'=>false,
                    'required'=>true));    
        $loc=$this->employeedetails->getLocationCode($this->session->userdata("user_id"));
        $selected="";
        if($loc=='MSFA'){
            $loc="MSDPL"; $selected="976";
        }elseif($loc=='MSDC'){
            $loc="MSDPL"; $selected="967";
        }
        
        
        if($dept=='1211' || $dept=='1216'){
            $selected="964";
        }
        elseif($dept=='1213'){
            $selected="965";
        }
        elseif($dept=='1207' || $dept=='1209' || $dept=='1210' || $dept=='1215' || $dept=='1220' || $dept=='1221'){
            $selected="966";
        }
        elseif($dept=='1212'){
            $selected="968";
        }
        elseif($dept=='1204' || $dept=='1205' || $dept=='1206' || $dept=='1208' || $dept=='1224' || $dept=='1225' || $dept=='1226'){
            $selected="970";
        }
        elseif($dept=='1302'){
            $selected="977";
        }
        elseif($dept=='1317'){
            $selected="978";
        }
        elseif($dept=='1303'){
            $selected="982";
        }
        elseif($dept=='1108'){
            $selected="983";
        }
// echo $selected;
        $nav_tools['doc_type']=$this->utilities->selectionBox(
                array('select_name'=>'doc_type',
                    'select_id'=>'doc_type',
                    'select_width'=>150,
                    'select_size'=>3,
                    'select_multiple'=>false,
                    'tables'=>array(0=>'lom_sel_master'),
                    'table_fields'=>array(array('lom_sel_master','id'),
                      array('lom_sel_master','selection')),
                    'default_condition'=>'lom_sel_master.`delete1`="0"',
                    'condition'=>'and lom_sel_master.`master_type`="'.$loc.'" ',
                    'order_by'=>array(array('lom_sel_master','selection','ASC')),
                    'search'=>false,
                    'search_fields'=>'',
                    'selected_value'=>$selected,
                    'debug'=>false,
                    'disabled'=>false,
                    'required'=>true));
        
        $nav_tools['emp_list']=$emp_list;    
        if($this->session->userdata("user_id") !=''){
            $this->load->view('prs_entry',$nav_tools);
        }else{
            $this->load->view('error');
        }
        $this->load->view('footer');
    }
    function getSuffixValue()
    {
        $id=$this->input->post('doc_type');
        $doc_value=$this->prs_master->getSuffixValue($id);
        $array=array('doc_value'=>$doc_value);
        echo json_encode($array);       
    }
    function getMatDescUOM()
    {
        $mat=$this->input->post('mcode');
        $block_status=$this->input->post('block_sts');
        $check_mcode=$this->prs_master->getmcodeno($mat);
        $mat_explode=explode('$',$check_mcode);
        
        if(empty($mat_explode[0]) && !empty($mat)){
            $array=array('desc'=>'error','uom'=>'error');
        }else{ if(empty($mat_explode[1]) && !empty($mat)){ $mat_explode[1]="NA"; }
            $array=array('desc'=>$mat_explode[0],'uom'=>$mat_explode[1]);
        }
        echo json_encode($array);       
    }
    function insertentry()
    { //exit();
        $subass=$this->input->post('subass');
        //$prs_verify=$this->input->post('prs_verify');
        
        $prs_verify='0';$prs_approve='0'; $prs_status='0';
        
        $dep=$this->employeedetails->getDeptCode($this->session->userdata("user_id"));
        if($dep==1212){ $prs_approve='900014';  $prs_status='2';  }
        else{
            
            $r_id=$this->employeedetails->getMgrId($this->session->userdata("user_id"));
            $r_role=$this->employeedetails->getAssRole($r_id);
            
        if($r_role=="HEAD" || $r_role=="MD" || $r_role=="DR" || $r_role=="CHAI"){
         $prs_approve=$r_id; $prs_status='2';
        }
        
        elseif($r_role=="TL"){ 
            
            $r_id1=$this->employeedetails->getMgrId($r_id);
            $r_role1=$this->employeedetails->getAssRole($r_id1);
            if($r_role1=="HEAD" || $r_role1=="MD" || $r_role1=="DR" || $r_role1=="CHAI")
            {
            $prs_approve=$r_id1; $prs_status='2';
            }
            elseif($r_role1=="HOD"){
                
                $prs_verify=$r_id1;$prs_status='1';
                $r_id2=$this->employeedetails->getMgrId($r_id1);
                $r_role2=$this->employeedetails->getAssRole($r_id2);
                if($r_role2=="HEAD" || $r_role2=="MD" || $r_role2=="DR" || $r_role2=="CHAI")
                {   
                    $prs_approve=$r_id2;
                }
            }
            elseif($r_role1=="GL")
            {
             $r_id3=$this->employeedetails->getMgrId($r_id1);
             $r_role3=$this->employeedetails->getAssRole($r_id3);
             if($r_role3=="HEAD" || $r_role3=="MD" || $r_role3=="DR" || $r_role3=="CHAI")
             { 
                 $prs_approve=$r_id3; $prs_status='2'; 
             }
             elseif($r_role3=='HOD'){
                $prs_verify=$r_id3;$prs_status='1';
                $r_id4=$this->employeedetails->getMgrId($r_id3);
                $r_role4=$this->employeedetails->getAssRole($r_id4);
                    if($r_role4=="HEAD" || $r_role4=="MD" || $r_role4=="DR" || $r_role4=="CHAI")
                    {  
                        $prs_approve=$r_id4;
                    }
                }
            }
        }
        
        elseif($r_role=="GL")
        {
             $r_id3=$this->employeedetails->getMgrId($r_id);
             $r_role3=$this->employeedetails->getAssRole($r_id3);
             if($r_role3=="HEAD" || $r_role3=="MD" || $r_role3=="DR" || $r_role3=="CHAI")
             { 
                 $prs_approve=$r_id3; $prs_status='2';  
             }
             elseif($r_role3=='HOD'){
                $prs_verify=$r_id3;$prs_status='1';
                $r_id4=$this->employeedetails->getMgrId($r_id3);
                $r_role4=$this->employeedetails->getAssRole($r_id4);
                    if($r_role4=="HEAD" || $r_role4=="MD" || $r_role4=="DR" || $r_role4=="CHAI")
                    {  
                        $prs_approve=$r_id4;  
                    }
                }
        }
        elseif($r_role=="HOD"){
            
             $prs_verify=$r_id;$prs_status='1';
             $r_id4=$this->employeedetails->getMgrId($r_id);
             $r_role4=$this->employeedetails->getAssRole($r_id4);
             if($r_role4=="HEAD" || $r_role4=="MD" || $r_role4=="DR" || $r_role4=="CHAI")
             {  $prs_approve=$r_id4; }
        }
    }
        //echo  $prs_approve.'<br/>'.$prs_verify.'<br/>'.$prs_status;
        //echo $prs_verify; echo $prs_approve; echo $prs_status;exit();
        $prs_pcode=$this->input->post('prs_pcode');
        $prs_qty=$this->input->post('prs_qty');
        $prs_make=$this->input->post('prs_make');
        $prs_cost=$this->input->post('prs_cost');
        $prs_category=$this->input->post('prs_category');
        $prs_rdate=$this->input->post('prs_rdate');
        $project=$this->input->post('project');
        $doc_type=$this->input->post('doc_type');
        
        $main_array=array('prs_createdby'=>$this->session->userdata("user_id"),
                          'prs_dept'=>$this->employeedetails->getDeptCode($this->session->userdata("user_id")),
                          'prs_verify'=>$prs_verify,
                          'prs_approve'=>$prs_approve,
                          'prs_project'=>$project,
                          'prs_doc_type'=>$doc_type,
                          'prs_status'=>$prs_status
                          );
        //print_r($main_array);
        $insert=$this->prs_master->insertNtry($main_array);
        
        $history_array=array('prs_ackno'=>$insert,
                             'prs_status'=>$prs_status,
                             'prs_associate'=>$this->session->userdata("user_id"),
                             'prs_comment'=>'PRS Released');
        //print_r($history_array);
        $this->prs_master->inserthisNtry($history_array);
        
        //$pdfpath=getcwd().'/application/views/attachments/DRAWING/PRS';
        
        for($i=0; $i<$subass; $i++){
        $l=$i+1;    //print_r($_FILES);
        if(@$_FILES['prs_dsheet'.$l]['name']!=''){ 
            $pdfpath=getcwd().'/application/views/attachments/DRAWING/PRS';
            $config['upload_path']=$pdfpath;
            $config['allowed_types']='*';
            $config['max_size'] = '100000';
            $this->load->library('upload',$config);
            $this->upload->initialize($config);

            $field_name = "prs_dsheet".$l;
            
            $this->upload->do_upload($field_name);
            $file_data=$this->upload->data();
            $prs_dsheet=$file_data['file_name'];
            }else{ 
                $prs_dsheet="";
            }
            
         if(@$_FILES['prs_esheet'.$l]['name']!=''){ 
            $pdfpath=getcwd().'/application/views/attachments/DRAWING/PRS';
            $config['upload_path']=$pdfpath;
            $config['allowed_types']='*';
            $config['max_size'] = '100000';
            $this->load->library('upload',$config);
            $this->upload->initialize($config);

            $field_name = "prs_esheet".$l;
            
            $this->upload->do_upload($field_name);
            $file_data=$this->upload->data();
            $prs_esheet=$file_data['file_name'];
            }else{
                $prs_esheet="";
            }
            
        $post_array=array('prs_ack'=>$insert,
                          'prs_pcode'=>$prs_pcode[$i],
                          'prs_qty'=>$prs_qty[$i],
                          'prs_make'=>$prs_make[$i],
                          'prs_cost'=>$prs_cost[$i],
                          'prs_category'=>$prs_category[$i],
                          'prs_rdate'=>date('Y-m-d',strtotime($prs_rdate[$i])),
                          'prs_dsheet'=>$prs_dsheet,
                          'prs_esheet'=>$prs_esheet,
                          );
        //print_r($post_array);
        $this->prs_master->insertItemNtry($post_array);
        }
        //redirect('prs/index/'.$insert);
        redirect('prs/index');
    }
    function listcategory()
    {
        $cat="<option value=''>--Select--</option>";
        $catnew=$this->prs_master->category(3);
        foreach($catnew as $i)
        {
            $cat.="<option value='".$i->category."'>".$i->categoryname."</option>";
        }
        echo $cat;
    }
    function prsverify(){
        $data['title']="PRS";
        $data['empcode']=$this->session->userdata("user_id");
        $data['employeedetails']=$this->employeedetails->getEmployeeName($this->session->userdata("user_id"));
        $data['empDept']=  $this->employeedetails->getDept($this->session->userdata("user_id"));
        $data['navigationmenu']=$this->navigationmenu->navigationTabs();        
        $this->load->view('header',$data);
        
        
        
        $role=$this->employeedetails->getAssRole($this->session->userdata("user_id"));
        if($this->session->userdata("user_id") !='900014' && $this->session->userdata("user_id") !='901379' && ($role=='HOD' || $role=='GL' || $role=='TM' || $role=='TL')){   
        $getAdminList=$this->prs_master->getalldata('1',$this->session->userdata("user_id"),'prs_verify'); //to get all records under HEAD  from db
           $nav_tools['tr']="";$i=1;
           
        $titleData['title']="PRS Verification";
        $this->load->view('title',$titleData);   
           
       foreach($getAdminList as $list)
        {
            $nav_tools['tr'].="<tr>
                <td>$i<br/><a  href='".base_url()."/index.php/inbox/prs/prs_vview/".$list->prs_ackno."/'>View</a></td>
                <td><a class='fancybox fancybox.ajax' href='".base_url()."/index.php/prs/history/".$list->prs_ackno."'>".$list->prs_ackno."</a></td>
                <td>".$this->prs_master->getprojectname($list->prs_project)."</td>    
                <td>".$this->employeedetails->getName($list->prs_createdby)."</td>        
                <td>".$this->employeedetails->getDept($list->prs_createdby)."</td>
                <td>".date('d-m-Y H:i:s',strtotime($list->timestamp))."</td>
                </tr>";
            
            $i++;
        } //end of foreach loop
        
            if($this->session->userdata("user_id")!=''){
                $this->load->view('inbox/prs_vverification',$nav_tools);
            }
            else{
                $this->load->view('error');
            }
        }/*elseif($this->session->userdata("user_id") =='900014' || $role=='HEAD' || $role=="MD" || $role=="DR" || $role=="CHAIRMAN"){
            $titleData['title']="PRS Approval";
            $this->load->view('title',$titleData);
            $getAdminList=$this->prs_master->getalldata('2',$this->session->userdata("user_id"),'prs_approve'); //to get all records under HEAD  from db
           $nav_tools['tr']="";$i=1;
       foreach($getAdminList as $list)
        {
           if(!empty($list->prs_verify)){ $prs_verify=$this->employeedetails->getName($list->prs_verify); }else{ $prs_verify="-";}
            $nav_tools['tr'].="<tr>
                <td>$i<br/><a  href='".base_url()."/index.php/inbox/prs/prs_aview/".$list->prs_ackno."/'>View</a></td>
                <td><a class='fancybox fancybox.ajax' href='".base_url()."/index.php/prs/history/".$list->prs_ackno."'>".$list->prs_ackno."</a></td>
                <td>".$this->prs_master->getprojectname($list->prs_project)."</td>    
                <td>".$this->employeedetails->getName($list->prs_createdby)."</td>        
                <td>".$this->employeedetails->getDept($list->prs_createdby)."</td>
                <td>".$prs_verify."</td>
                <td>".date('d-m-Y H:i:s',strtotime($list->timestamp))."</td>
                </tr>";
            
            $i++;
        } //end of foreach loop
        
            if($this->session->userdata("user_id")!=''){
                $this->load->view('inbox/prs_averification',$nav_tools);
            }
            else{
                $this->load->view('error');
            } 
        }*/elseif($this->session->userdata("user_id") =='900014' || $this->session->userdata("user_id") =='901379' || $role=='HEAD' || $role=="MD" || $role=="DR" || $role=="CHAIRMAN"){
            $titleData['title']="PRS Approval";
            $this->load->view('title',$titleData);
            $getAdminList=$this->prs_master->getalldata('2',$this->session->userdata("user_id"),'prs_approve'); //to get all records under HEAD  from db
           $nav_tools['tr']="";$i=1;
       foreach($getAdminList as $list)
        {  $j=1;$repeat_array=array();
           if(!empty($list->prs_verify)){ $prs_verify=$this->employeedetails->getName($list->prs_verify)."<hr style='margin : 0px;'>"; }else{ $prs_verify="";}
           
           $getitemList=$this->prs_master->getitemslist($list->prs_ackno); //print_r($getitemList);
           $rowspan=$this->prs_master->getitemscount($list->prs_ackno);   
           foreach($getitemList as $list_item){
               
           $uom_view=$this->utilities->getUOMText($list_item->prs_pcode);
           if(empty($uom_view)){ $uom_view="NA"; }else{ $uom_view=$uom_view; }
           array_push($repeat_array,$list->prs_ackno);                 
               
           if(!empty($list_item->prs_esheet)){ $prs_esheet="<a href='".base_url()."/index.php/inbox/prs/attachmentdwn/".$list_item->prs_esheet."'>Attachment</a>"; }else{ $prs_esheet="NA";}
           if(!empty($list_item->prs_dsheet)){ $prs_dsheet="<a href='".base_url()."/index.php/inbox/prs/attachmentdwn/".$list_item->prs_dsheet."'>Attachment</a>"; }else{ $prs_dsheet="NA";}
                
           $nav_tools['tr'].="<tr style='border :55%;'>";
           if(@$repeat_array[$j-1] !=@$repeat_array[$j]){ 
                $nav_tools['tr'].="
                    <td rowspan='".$rowspan."'>
                    <input type='radio' value='3'  title='Approve' onClick='getReasonBox(".$i.",3)'' name='approve".$i."' >
                    <input type='radio' value='5'  title='Hold' onClick='getReasonBox(".$i.",5)'' name='approve".$i."' >
                    <input type='radio' value='6' title='Reject' onClick='getReasonBox(".$i.",6)' name='approve".$i."' >
                    <input type='radio' value='4'  title='Revert' onClick='getReasonBox(".$i.",4)' name='approve".$i."'>
                <br><textarea style='width :105px; height:35px;' id='prs_comment".$i."' class='textareawidth' name='prs_comment".$i."' ></textarea></td><td rowspan='".$rowspan."' style=' text-align: center;'>$i - ".$list->prs_ackno."</td>
                        <td rowspan='".$rowspan."' style=' text-align: center;'>
                ".$this->prs_master->getprojectname($list->prs_project)."<hr style='height: 1px; background-color: #000000; margin : 1px;'> 
                ".$this->employeedetails->getName($list->prs_createdby)."<hr style='height: 1px; background-color: #000000; margin : 1px;'>
                ".$prs_verify."<input type='hidden' id='prs_ackno' name='prs_ackno[]' value='".$list->prs_ackno."'></td>"; }
                $nav_tools['tr'].="
                <td style=' text-align: center;'><input type='hidden' id='prs_item_id' name='prs_item_id[]' value='".$list_item->prs_item_id."'><b>".$list_item->prs_pcode."</b><br/>".$this->utilities->getShortText($list_item->prs_pcode)."</td>
                <td style=' text-align: center;'>".$uom_view."</td>    
                <td style=' text-align: center;'>".$list_item->prs_qty."</td>
                <td style=' text-align: center;'>".$list_item->prs_make."</td>
                <td style=' text-align: center;'>".$list_item->prs_cost."</td>
                <td style=' text-align: center;'>".$list_item->prs_cmt."</td>      
                <td style=' text-align: center;'>".$this->prs_master->categoryname($list_item->prs_category)."</td>
                <td style=' text-align: center;'>".date('d-m-Y',strtotime($list_item->prs_rdate))."</td>
                <td style=' text-align: center;'>".$prs_dsheet."</td>
                <td style=' text-align: center;'>".$prs_esheet."</td>
                <td style=' text-align: center;'><img onclick=deleteRec(".$list_item->prs_item_id."); src='".base_url()."/public/images/onebit_33.png' class='cursor_pointer'  width='15' height='15'/></td>";
                /*if(@$repeat_array[$j-1] !=@$repeat_array[$j]){ 
                 $nav_tools['tr'].="<td rowspan='".$rowspan."'>
                    <input type='radio' value='3'  title='Approve' onClick='getReasonBox(".$i.",3)'' name='approve".$i."' >
                    <input type='radio' value='5'  title='Hold' onClick='getReasonBox(".$i.",5)'' name='approve".$i."' >
                    <input type='radio' value='6' title='Reject' onClick='getReasonBox(".$i.",6)' name='approve".$i."' >
                    <input type='radio' value='4'  title='Revert' onClick='getReasonBox(".$i.",4)' name='approve".$i."'>
                <br><textarea style='width :105px; height:35px;' id='prs_comment".$i."' class='textareawidth' name='prs_comment".$i."' ></textarea></td>"; }*/
               $nav_tools['tr'].="</tr>";
           }
           $j++;
           $i++;
        } //end of foreach loop
        /*
         if(!empty($list->prs_verify)){ $prs_verify=$this->employeedetails->getName($list->prs_verify); }else{ $prs_verify="-";}
            $nav_tools['tr'].="<tr>
                <td>$i<br/><a  href='".base_url()."/index.php/inbox/prs/prs_aview/".$list->prs_ackno."/'>View</a></td>
                <td><a class='fancybox fancybox.ajax' href='".base_url()."/index.php/prs/history/".$list->prs_ackno."'>".$list->prs_ackno."</a></td>
                <td>".$this->prs_master->getprojectname($list->prs_project)."</td>
                <td>".$this->employeedetails->getName($list->prs_createdby)."</td>        
                <td>".$this->employeedetails->getDept($list->prs_createdby)."</td>
                <td>".@$prs_verify."</td>   
                <td>".date('d-m-Y H:i:s',strtotime($list->timestamp))."</td>
                <td>".$tr_items."</td>
                </tr>";
            
            $i++;
                
         */
        
            if($this->session->userdata("user_id")!=''){
                $this->load->view('inbox/prs_averification',$nav_tools);
            }
            else{
                $this->load->view('error');
            } 
        }
        $this->load->view('footer');
    }
    function prsverify_cap(){
        $data['title']="PRS";
        $data['empcode']=$this->session->userdata("user_id");
        $data['employeedetails']=$this->employeedetails->getEmployeeName($this->session->userdata("user_id"));
        $data['empDept']=  $this->employeedetails->getDept($this->session->userdata("user_id"));
        $data['navigationmenu']=$this->navigationmenu->navigationTabs();        
        $this->load->view('header',$data);
        
        
        
        $role=$this->employeedetails->getAssRole($this->session->userdata("user_id"));
        if($this->session->userdata("user_id") =='900014'  || $this->session->userdata("user_id")=='901379' || $role=='HEAD' || $role=='HOD' || $role=='GL' || $role=='TM' || $role=='TL'){   
        $getAdminList=$this->prs_master->getalldata('1',$this->session->userdata("user_id"),'prs_verify'); //to get all records under HEAD  from db
           $nav_tools['tr']="";$i=1;
           
        $titleData['title']="PRS Verification";
        $this->load->view('title',$titleData);   
           
       foreach($getAdminList as $list)
        {
            $nav_tools['tr'].="<tr>
                <td>$i<br/><a  href='".base_url()."/index.php/inbox/prs/prs_vview/".$list->prs_ackno."/'>View</a></td>
                <td><a class='fancybox fancybox.ajax' href='".base_url()."/index.php/prs/history/".$list->prs_ackno."'>".$list->prs_ackno."</a></td>
                <td>".$this->prs_master->getprojectname($list->prs_project)."</td>    
                <td>".$this->employeedetails->getName($list->prs_createdby)."</td>        
                <td>".$this->employeedetails->getDept($list->prs_createdby)."</td>
                <td>".date('d-m-Y H:i:s',strtotime($list->timestamp))."</td>
                </tr>";
            
            $i++;
        } //end of foreach loop
        
            if($this->session->userdata("user_id")!=''){
                $this->load->view('inbox/prs_vverification',$nav_tools);
            }
            else{
                $this->load->view('error');
            }
        }
        $this->load->view('footer');
    }
    function prs_vview(){
        $data['title']="PRS Edit";
        $data['empcode']=$this->session->userdata("user_id");
        $data['employeedetails']=$this->employeedetails->getEmployeeName($this->session->userdata("user_id"));
        $data['empDept']=  $this->employeedetails->getDept($this->session->userdata("user_id"));
        $data['navigationmenu']=$this->navigationmenu->navigationTabs();        
        $this->load->view('header',$data);
        
        $titleData['title']="PRS Edit";
        $this->load->view('title',$titleData);
        $prs_ackno=$this->uri->segment(4);
        $nav_tools['prs_ackno']=$prs_ackno;
        
        $pname=$this->prs_master->getprssapno($prs_ackno);//print_r($pname);
        foreach($pname as $pname_list);
        $nav_tools['prs_project']=$this->prs_master->getprojectname($pname_list->prs_project);
        
        $nav_tools['prs_status']=$this->utilities->selectionBox(
                array('select_name'=>'prs_status',
                    'select_id'=>'prs_status',
                    'select_width'=>150,
                    'select_size'=>3,
                    'select_multiple'=>false,
                    'tables'=>array(0=>'lom_sel_master'),
                    'table_fields'=>array(array('lom_sel_master','suffix'),
                      array('lom_sel_master','selection')),
                    'default_condition'=>'lom_sel_master.`delete1`="0" and `category`="106"',
                    'condition'=>' and `master_type`="PRS STATUS" and `id` !="948" and `id` !="949"',
                    'order_by'=>array(array('lom_sel_master','selection','ASC')),
                    'search'=>false,
                    'search_fields'=>'',
                    'selected_value'=>'2',
                    'debug'=>false,
                    'disabled'=>false,
                    'required'=>true));
        
        $dept=$this->employeedetails->getDeptCode($this->session->userdata("user_id"));
        $emp_list="<option value=''>--Select--</option>";
            $empnew=$this->prs_master->listemp($dept);
            foreach($empnew as $m)
            {
                $emp_list.="<option value='".$m->empcode."'>".$m->empname."</option>";
            }
        $nav_tools['emp_list']=$emp_list;
        $getAdminList=$this->prs_master->getitemslist($prs_ackno); //to get all records under HEAD  from db
        $nav_tools['tr']="";$i=1;
       foreach($getAdminList as $list)
        {
            if(!empty($list->prs_esheet)){ $prs_esheet="<a href='".base_url()."/index.php/inbox/prs/attachmentdwn/".$list->prs_esheet."'>Attachment</a>"; }else{ $prs_esheet="NA";}
            if(!empty($list->prs_dsheet)){ $prs_dsheet="<a href='".base_url()."/index.php/inbox/prs/attachmentdwn/".$list->prs_dsheet."'>Attachment</a>"; }else{ $prs_dsheet="NA";}
            
            $nav_tools['tr'].="<tr>
                <td>$i<input type='hidden' id='prs_item_id' name='prs_item_id[]' value='".$list->prs_item_id."'><br/></td>
                <td><a class='fancybox fancybox.ajax' href='".base_url()."/index.php/prs/history/".$list->prs_ack."'>".$list->prs_ack."</a></td>
                <td>".$list->prs_pcode."</td>
                <td>".$this->utilities->getShortText($list->prs_pcode)."</td>
                <td>".$this->utilities->getUOMText($list->prs_pcode)."</td>    
                <td><input  style='width:80%;' type='text' autocomplete='off' id='prs_qty' name='prs_qty[]' value='".$list->prs_qty."' /></td>
                <td><input type='text' autocomplete='off' id='prs_make' name='prs_make[]' value='".$list->prs_make."' /></td>
                <td>".$list->prs_cost."</td>
                <td>".$list->prs_cmt."</td>      
                <td>".$this->prs_master->categoryname($list->prs_category)."</td>
                <td>".date('d-m-Y',strtotime($list->prs_rdate))."</td>
                <td>".$prs_dsheet."</td>
                <td>".$prs_esheet."</td>
                <td><img onclick=deleteRec(".$list->prs_item_id."); src='".base_url()."/public/images/onebit_33.png' class='cursor_pointer'  width='15' height='15'/></td>
                </tr>";
            
            $i++;
        } //end of foreach loop
        
        if($this->session->userdata("user_id")!=''){
            $this->load->view('inbox/prs_vedit',$nav_tools);
        }else{
            $this->load->view('error');
        }
         $this->load->view('footer');
    }
    function prs_vedit(){ //echo '45';exit();
        $prs_item_id=$this->input->post('prs_item_id');
        $prs_qty=$this->input->post('prs_qty');
        $prs_make=$this->input->post('prs_make');
        //$prs_approve=$this->input->post('prs_approve');
        $prs_ackno=$this->input->post('prs_ackno');
        $prs_status=$this->input->post('prs_status');
        
        for($i=0;$i<count($prs_item_id);$i++){
            $post_array=array('prs_qty'=>$prs_qty[$i],
                              'prs_make'=>$prs_make[$i]);
            $this->prs_master->updateitems($post_array,$prs_item_id[$i]); 
        }
        
        $update_main=array(//'prs_approve'=>$prs_approve,
                           'prs_status'=>$prs_status);//print_r($update_main);
            $this->prs_master->updatemain($update_main,$prs_ackno);
        
        $prs_comment=$this->input->post('prs_comment');
        if(empty($prs_comment)){ $prs_comment="PRS Verified";}    
            
        $history_array=array('prs_ackno'=>$prs_ackno,
                             'prs_status'=>$prs_status,
                             'prs_associate'=>$this->session->userdata("user_id"),
                             'prs_comment'=>$prs_comment);
        //print_r($history_array);
        $this->prs_master->inserthisNtry($history_array);
        
        $approver=$this->prs_master->getprssapno($prs_ackno);
        foreach($approver as $approver_list);
                        if($prs_status=='2'){ 
                        $from=$this->employeedetails->getMailId($this->session->userdata("user_id"));
                        //$from="srikanth_p@medhaindia.com";   
                        //$to="srikanth_p@medhaindia.com";
                        //$from="srikanth_p@medhaindia.com";   
                        $to=$this->employeedetails->getMailId($approver_list->prs_approve);
                        $cc=$from.','.$this->employeedetails->getMailId($approver_list->prs_createdby);
                        //$cc='';
                        $subject='';
                        $subject='PRS Details - '.$prs_ackno;
                        $bcc='';
                        //$bcc='';
                        $body='';
                        $body.='<html><body style="background-color: #F8F8FF; ">';
                        $body.='<i>Dear Sir/Madam,</i><br /></br>';
                        $body.='Please Approve the below PRS Details.';
                        
                        $body.='<table style="width:100%;">
                                    <tr><td align="center"><b>Project </b></td>
                                    <td align="center"><b>Requested By</b></td>
                                    <td align="center"><b>Department</b></td>
                                    <td align="center"><b>Verified By</b></td>
                                    </tr>
                                    <tr><td align="center">'.$this->prs_master->getprojectname($approver_list->prs_project).'</td>
                                        <td align="center">'.$this->employeedetails->getName($approver_list->prs_createdby).'</b></td>
                                        <td align="center">'.$this->employeedetails->getDept($approver_list->prs_createdby).'</b></td>
                                        <td align="center">'.$this->employeedetails->getName($approver_list->prs_verify).'</b></td></tr></table>';
                         
                         
                        $body.='<br /><table border="1" cellpadding="0" cellspacing="0">
                                    <tr  style="background-color: #e3e3e3;">
                                        <td align="center"><b>SL No</b></td>
                                        <td align="center"><b>Part Code</b></td>
                                        <td align="center"><b>Part Name</b></td>
                                        <td align="center"><b>UOM</b></td>
                                        <td align="center"><b>Qty</b></td>
                                        <td align="center"><b>Preferred Make</b></td>
                                        <td align="center"><b>Remarks/Purpose</b></td>
                                        <td align="center"><b>Material Type </b></td>
                                        <td align="center"><b>Required Date</b></td></tr>';
                        $mail=$this->prs_master->getitemslist($prs_ackno);
                        $j=1;
                        foreach($mail as $maildetail){
                        
                        $uom_view=$this->utilities->getUOMText($maildetail->prs_pcode);
                        if(empty($uom_view)){ $uom_view="NA"; }else{ $uom_view=$uom_view; }
                        
                        $body.='<tr><td align="center">'.$j.'</td>
                                    <td align="center">'.$maildetail->prs_pcode.'</td>
                                    <td>'.$this->utilities->getShortText($maildetail->prs_pcode).'</td>
                                    <td align="center">'.$uom_view.'</td>
                                    <td align="center">'.$maildetail->prs_qty.'</td>
                                    <td align="center">'.$maildetail->prs_make.'</td>
                                    <td align="center">'.$maildetail->prs_cmt.'</td>
                                    <td align="center">'.$this->prs_master->categoryname($maildetail->prs_category).'</td>
                                    <td align="center">'.date('d-m-Y',strtotime($maildetail->prs_rdate)).'</td>    
                                </tr>';$j++;
                        }
                        

                $body.='</table>';
                $click=" Please click <a href='".base_url()."'>here</a> to give the reply.</br>";
                $body.='<br>'.$click.'<br>Regards,<br>';
                $body.='<em>'.$this->employeedetails->getName($this->session->userdata("user_id")).'</em>';
                $body.='</body></html>';
                $mailArray=array('from'=>$from,'to'=>$to,'cc'=>$cc,'bcc'=>$bcc,'subject'=>$subject,'body'=>$body);
                //print_r($mailArray);
                if(!empty($to) && $prs_status=='2'){
                $this->utilities->sendingmail($mailArray);
                }		
                unset($to,$cc,$bcc,$subject,$body);
                        }else{
                 
                        $from=$this->employeedetails->getMailId($this->session->userdata("user_id"));
                        //$from="srikanth_p@medhaindia.com";   
                        //$to="srikanth_p@medhaindia.com";
                        //$from="srikanth_p@medhaindia.com";   
                        $to=$this->employeedetails->getMailId($approver_list->prs_createdby);
                        //$cc=$from.','.$this->employeedetails->getMailId($approver_list->prs_createdby);
                        $cc='';
                        $subject='';
                        $subject='PRS '.$this->prs_master->getStatusValue($prs_status).' - '.$prs_ackno;
                        //$subject='PRS Details - '.$prs_ackno;
                        $bcc='';
                        //$bcc='';
                        $body='';
                        $body.='<html><body style="background-color: #F8F8FF; ">';
                        $body.='<i>Dear Associate,</i><br /></br>';
                        $body.='PRS status is on <b>'.$this->prs_master->getStatusValue($prs_status).'</b>. Please find the comments <b>'.$prs_comment.'</b>';
                        
                        $body.='<table style="width:100%;">
                                    <tr><td align="center"><b>Project </b></td>
                                    <td align="center"><b>Verified By</b></td></tr>
                                    <tr><td align="center">'.$this->prs_master->getprojectname($approver_list->prs_project).'</td>
                                        <td align="center">'.$this->employeedetails->getName($approver_list->prs_verify).'</b></td></tr></table>';
                         
                         
                        $body.='<br /><table border="1" cellpadding="0" cellspacing="0">
                                    <tr  style="background-color: #e3e3e3;">
                                        <td align="center"><b>SL No</b></td>
                                        <td align="center"><b>Part Code</b></td>
                                        <td align="center"><b>Part Name</b></td>
                                        <td align="center"><b>UOM</b></td>
                                        <td align="center"><b>Qty</b></td>
                                        <td align="center"><b>Preferred Make</b></td>
                                        <td align="center"><b>Remarks/Purpose</b></td>
                                        <td align="center"><b>Material Type </b></td>
                                        <td align="center"><b>Required Date</b></td></tr>';
                        $mail=$this->prs_master->getitemslist($prs_ackno);
                        $j=1;
                        foreach($mail as $maildetail){
                        
                        $uom_view=$this->utilities->getUOMText($maildetail->prs_pcode);
                        if(empty($uom_view)){ $uom_view="NA"; }else{ $uom_view=$uom_view; }
                        
                        $body.='<tr><td align="center">'.$j.'</td>
                                    <td align="center">'.$maildetail->prs_pcode.'</td>
                                    <td>'.$this->utilities->getShortText($maildetail->prs_pcode).'</td>
                                    <td align="center">'.$uom_view.'</td>
                                    <td align="center">'.$maildetail->prs_qty.'</td>
                                    <td align="center">'.$maildetail->prs_make.'</td>
                                    <td align="center">'.$maildetail->prs_cmt.'</td>
                                    <td align="center">'.$this->prs_master->categoryname($maildetail->prs_category).'</td>
                                    <td align="center">'.date('d-m-Y',strtotime($maildetail->prs_rdate)).'</td>    
                                </tr>';$j++;
                        }
                        

                $body.='</table>';
                $click=" Please click <a href='".base_url()."'>here</a> to give the reply.</br>";
                $body.='<br>'.$click.'<br>Regards,<br>';
                $body.='<em>'.$this->employeedetails->getName($this->session->userdata("user_id")).'</em>';
                $body.='</body></html>';
                $mailArray=array('from'=>$from,'to'=>$to,'cc'=>$cc,'bcc'=>$bcc,'subject'=>$subject,'body'=>$body);
                //print_r($mailArray);
                if(!empty($to)){
                $this->utilities->sendingmail($mailArray);
                }	
                unset($to,$cc,$bcc,$subject,$body);
                        }
        redirect('inbox/prs/prsverify');
    }
    function prsapprove(){
        $data['title']="PRS Approve";
        $data['empcode']=$this->session->userdata("user_id");
        $data['employeedetails']=$this->employeedetails->getEmployeeName($this->session->userdata("user_id"));
        $data['empDept']=  $this->employeedetails->getDept($this->session->userdata("user_id"));
        $data['navigationmenu']=$this->navigationmenu->navigationTabs();        
        $this->load->view('header',$data);
        
        $titleData['title']="PRS Approve";
        $this->load->view('title',$titleData);
        
           $getAdminList=$this->prs_master->getalldata('2',$this->session->userdata("user_id"),'prs_approve'); //to get all records under HEAD  from db
           $nav_tools['tr']="";$i=1;
       foreach($getAdminList as $list)
        {
           if(!empty($list->prs_verify)){ $prs_verify=$this->employeedetails->getName($list->prs_verify); }else{ $prs_verify="-";}
            $nav_tools['tr'].="<tr>
                <td>$i<br/><a  href='".base_url()."/index.php/prs/prs_aview/".$list->prs_ackno."/'>View</a></td>
                <td><a class='fancybox fancybox.ajax' href='".base_url()."/index.php/prs/history/".$list->prs_ackno."'>".$list->prs_ackno."</a></td>
                <td>".$this->prs_master->getprojectname($list->prs_project)."</td>    
                <td>".$this->employeedetails->getName($list->prs_createdby)."</td>        
                <td>".$this->employeedetails->getDept($list->prs_createdby)."</td>
                <td>".$prs_verify."</td>
                <td>".date('d-m-Y H:i:s',strtotime($list->timestamp))."</td>
                </tr>";
            
            $i++;
        } //end of foreach loop
        
        if($this->session->userdata("user_id")!=''){
            $this->load->view('prs_averification',$nav_tools);
        }else{
            $this->load->view('error');
        }
        $this->load->view('footer');
    }
    function prs_aview(){
        $data['title']="PRS Edit";
        $data['empcode']=$this->session->userdata("user_id");
        $data['employeedetails']=$this->employeedetails->getEmployeeName($this->session->userdata("user_id"));
        $data['empDept']=  $this->employeedetails->getDept($this->session->userdata("user_id"));
        $data['navigationmenu']=$this->navigationmenu->navigationTabs();        
        $this->load->view('header',$data);
        
        $titleData['title']="PRS Edit";
        $this->load->view('title',$titleData);
        $prs_ackno=$this->uri->segment(4);
        $nav_tools['prs_ackno']=$prs_ackno;
        
        
        $pname=$this->prs_master->getprssapno($prs_ackno);//print_r($pname);
        foreach($pname as $pname_list);
        $nav_tools['prs_project']=$this->prs_master->getprojectname($pname_list->prs_project);
        
         $nav_tools['prs_status']=$this->utilities->selectionBox(
                array('select_name'=>'prs_status',
                    'select_id'=>'prs_status',
                    'select_width'=>150,
                    'select_size'=>3,
                    'select_multiple'=>false,
                    'tables'=>array(0=>'lom_sel_master'),
                    'table_fields'=>array(array('lom_sel_master','suffix'),
                      array('lom_sel_master','selection')),
                    'default_condition'=>'lom_sel_master.`delete1`="0" and `category`="106"',
                    'condition'=>' and `master_type`="PRS STATUS" and `id` !="944" and `id` !="949"',
                    'order_by'=>array(array('lom_sel_master','selection','ASC')),
                    'search'=>false,
                    'search_fields'=>'',
                    'selected_value'=>'3',
                    'debug'=>false,
                    'disabled'=>false,
                    'required'=>true));
        
        $getAdminList=$this->prs_master->getitemslist($prs_ackno); //to get all records under HEAD  from db
        $nav_tools['tr']="";$i=1;
       foreach($getAdminList as $list)
        {
            if(!empty($list->prs_esheet)){ $prs_esheet="<a href='".base_url()."/index.php/inbox/prs/attachmentdwn/".$list->prs_esheet."'>Attachment</a>"; }else{ $prs_esheet="NA";}
            if(!empty($list->prs_dsheet)){ $prs_dsheet="<a href='".base_url()."/index.php/inbox/prs/attachmentdwn/".$list->prs_dsheet."'>Attachment</a>"; }else{ $prs_dsheet="NA";}
            
            $nav_tools['tr'].="<tr>
                <td>$i<input type='hidden' id='prs_item_id' name='prs_item_id[]' value='".$list->prs_item_id."'><br/></td>
                <td><a class='fancybox fancybox.ajax' href='".base_url()."/index.php/prs/history/".$list->prs_ack."'>".$list->prs_ack."</a></td>
                <td>".$list->prs_pcode."</td>
                <td>".$this->utilities->getShortText($list->prs_pcode)."</td>
                <td>".$this->utilities->getUOMText($list->prs_pcode)."</td>   
                <td>".$list->prs_qty."</td>
                <td>".$list->prs_make."</td>
                <td>".$list->prs_cost."</td>
                <td>".$list->prs_cmt."</td>  
                <td>".$this->prs_master->categoryname($list->prs_category)."</td>
                <td>".date('d-m-Y',strtotime($list->prs_rdate))."</td> 
                <td>".$prs_dsheet."</td>
                <td>".$prs_esheet."</td>
                <td><img onclick=deleteRec(".$list->prs_item_id."); src='".base_url()."/public/images/onebit_33.png' class='cursor_pointer'  width='15' height='15'/></td>
                </tr>";
            
            $i++;
        } //end of foreach loop
        
        if($this->session->userdata("user_id")!=''){
            $this->load->view('inbox/prs_aedit',$nav_tools);
        }else{
            $this->load->view('error');
        }
         $this->load->view('footer');
    }
    function prs_aedit(){ //echo '11';exit();
        //$prs_item_id=$this->input->post('prs_item_id');
        //$prs_qty=$this->input->post('prs_qty');
        //$prs_make=$this->input->post('prs_make');
        //$prs_approve=$this->input->post('prs_approve');
        $prs_ackno=$this->input->post('prs_ackno');
        $prs_status=$this->input->post('prs_status');
        
        $ack_nolist=$this->prs_master->getprssapno($prs_ackno);
        foreach($ack_nolist as $ack_nosort);
        
        /*for($i=0;$i<count($prs_item_id);$i++){
            $post_array=array('prs_qty'=>$prs_qty[$i],
                              'prs_make'=>$prs_make[$i]);
            $this->prs_master->updateitems($post_array,$prs_item_id[$i]); 
        }*/
        
        $update_main=array('prs_status'=>$prs_status);//print_r($update_main);
        $this->prs_master->updatemain($update_main,$prs_ackno);
        
        $prs_comment=$this->input->post('prs_comment');
        if(empty($prs_comment)){ $prs_comment="PRS Approved";}    
            
        $history_array=array('prs_ackno'=>$prs_ackno,
                             'prs_status'=>$prs_status,
                             'prs_associate'=>$this->session->userdata("user_id"),
                             'prs_comment'=>$prs_comment);
        //print_r($history_array);
        $this->prs_master->inserthisNtry($history_array);
        
        
        if($prs_status=='3'){
                        $from=$this->employeedetails->getMailId($this->session->userdata("user_id"));
                        //$from="srikanth_p@medhaindia.com";   
                        //$to="srikanth_p@medhaindia.com";  
                        $to="mmrnd@medha.com,rndplanning@medha.com";
                       // $cc=$this->employeedetails->getMailId($ack_nosort->prs_createdby); As per Subho sir mail on 26.09.2020 removed cc
                        $cc='';
                        $subject='';
                        $subject='PRS Details - '.$prs_ackno;
                        $bcc='';
                        //$bcc='';
                        $body='';
                        $body.='<html><body style="background-color: #F8F8FF; ">';
                        $body.='<i>Dear Associate,</i><br /></br>';
                        $body.='Please find the below PRS Details.';

                        $body.='<table style="width:100%;">
                                    <tr><td align="center"><b>Project </b></td>';
                        if(!empty($ack_nosort->prs_verify)){  $body.='<td align="center"><b>Verified By</b></td>'; }
                          $body.='<td align="center"><b>Approved By</b></td></tr>';
                         $body.='<tr><td align="center">'.$this->prs_master->getprojectname($ack_nosort->prs_project).'</td>';
                         if(!empty($ack_nosort->prs_verify)){  $body.='<td align="center">'.$this->employeedetails->getName($ack_nosort->prs_verify).'</b></td>'; }
                         $body.='<td align="center">'.$this->employeedetails->getName($ack_nosort->prs_approve).'</td></tr></table>';
                          
                         $body.='<br /><table border="1" cellpadding="0" cellspacing="0">
                                    <tr  style="background-color: #e3e3e3;">
                                        <td align="center"><b>SL No</b></td>
                                        <td align="center"><b>Part Code</b></td>
                                        <td align="center"><b>Part Name</b></td>
                                        <td align="center"><b>UOM</b></td>
                                        <td align="center"><b>Qty</b></td>
                                        <td align="center"><b>Preferred Make/Manufacturer</b></td>
                                        <td align="center"><b>Remarks/Purpose</b></td>
                                        <td align="center"><b>Material Type </b></td>
                                        <td align="center"><b>Required Date</b></td></tr>';
                        $mail=$this->prs_master->getitemslist($prs_ackno);
                        $j=1;
                        foreach($mail as $maildetail){
                        $uom_view=$this->utilities->getUOMText($maildetail->prs_pcode);
                        if(empty($uom_view)){ $uom_view="NA"; }else{ $uom_view=$uom_view; }
                        $body.='<tr><td align="center">'.$j.'</td>
                                    <td align="center">'.$maildetail->prs_pcode.'</td>
                                    <td>'.$this->utilities->getShortText($maildetail->prs_pcode).'</td>
                                    <td align="center">'.$uom_view.'</td>
                                    <td align="center">'.$maildetail->prs_qty.'</td>
                                    <td align="center">'.$maildetail->prs_make.'</td>
                                    <td align="center">'.$maildetail->prs_cmt.'</td>
                                    <td align="center">'.$this->prs_master->categoryname($maildetail->prs_category).'</td>
                                    <td align="center">'.date('d-m-Y',strtotime($maildetail->prs_rdate)).'</td>    
                                </tr>';$j++;
                        }
                        

                $body.='</table>';
                $body.='<br><br>Regards,<br>';
                $body.='<em>'.$this->employeedetails->getName($this->session->userdata("user_id")).'</em>';
                $body.='</body></html>';
                $mailArray=array('from'=>$from,'to'=>$to,'cc'=>$cc,'bcc'=>$bcc,'subject'=>$subject,'body'=>$body);
                //print_r($mailArray);
                $this->utilities->sendingmail($mailArray);		
                unset($to,$cc,$bcc,$subject,$body);
        }
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        redirect('inbox/prs/prsverify');
    }
    function prs_aedit_new(){ //exit();
        $prs_ackno=$this->input->post('prs_ackno');
        $prs_status=$this->input->post('prs_status');
        //print_r($prs_ackno);exit();
        for($i=0;$i<count($prs_ackno);$i++){ 
        $prs_status=$this->input->post('approve'.($i+1));
        if(!empty($prs_status)){ 
        $ack_nolist=$this->prs_master->getprssapno($prs_ackno[$i]);
        foreach($ack_nolist as $ack_nosort);
        
        $update_main=array('prs_status'=>$prs_status);//print_r($update_main);
        $this->prs_master->updatemain($update_main,$prs_ackno[$i]);
        
        $prs_comment=$this->input->post('prs_comment'.($i+1));
        if(empty($prs_comment)){ $prs_comment="PRS Approved";}    
            
        $history_array=array('prs_ackno'=>$prs_ackno[$i],
                             'prs_status'=>$prs_status,
                             'prs_associate'=>$this->session->userdata("user_id"),
                             'prs_comment'=>$prs_comment);
        //print_r($history_array);
        $this->prs_master->inserthisNtry($history_array);
        
        
        if($prs_status=='3'){
                        $from=$this->employeedetails->getMailId($this->session->userdata("user_id"));
                        //$from="srikanth_p@medhaindia.com";   
                        //$to="srikanth_p@medhaindia.com";  
                        $to="mmrnd@medha.com,rndplanning@medha.com";
                        //$cc=$this->employeedetails->getMailId($ack_nosort->prs_createdby); As per Subho sir mail on 26.09.2020 removed cc
                        $cc='';
                        $subject='';
                        $subject='PRS Details - '.$prs_ackno[$i];
                        $bcc='';
                        //$bcc='';
                        $body='';
                        $body.='<html><body style="background-color: #F8F8FF; ">';
                        $body.='<i>Dear Associate,</i><br /></br>';
                        $body.='Please find the below PRS Details.';

                        $body.='<table style="width:100%;">
                                    <tr><td align="center"><b>Project </b></td>';
                        if(!empty($ack_nosort->prs_verify)){  $body.='<td align="center"><b>Verified By</b></td>'; }
                          $body.='<td align="center"><b>Approved By</b></td></tr>';
                         $body.='<tr><td align="center">'.$this->prs_master->getprojectname($ack_nosort->prs_project).'</td>';
                         if(!empty($ack_nosort->prs_verify)){  $body.='<td align="center">'.$this->employeedetails->getName($ack_nosort->prs_verify).'</b></td>'; }
                         $body.='<td align="center">'.$this->employeedetails->getName($ack_nosort->prs_approve).'</td></tr></table>';
                          
                         $body.='<br /><table border="1" cellpadding="0" cellspacing="0">
                                    <tr  style="background-color: #e3e3e3;">
                                        <td align="center"><b>SL No</b></td>
                                        <td align="center"><b>Part Code</b></td>
                                        <td align="center"><b>Part Name</b></td>
                                        <td align="center"><b>UOM</b></td>
                                        <td align="center"><b>Qty</b></td>
                                        <td align="center"><b>Preferred Make/Manufacturer</b></td>
                                        <td align="center"><b>Remarks/Purpose</b></td>
                                        <td align="center"><b>Material Type </b></td>
                                        <td align="center"><b>Required Date</b></td></tr>';
                        $mail=$this->prs_master->getitemslist($prs_ackno[$i]);
                        $j=1;
                        foreach($mail as $maildetail){
                        $uom_view=$this->utilities->getUOMText($maildetail->prs_pcode);
                        if(empty($uom_view)){ $uom_view="NA"; }else{ $uom_view=$uom_view; }
                        $body.='<tr><td align="center">'.$j.'</td>
                                    <td align="center">'.$maildetail->prs_pcode.'</td>
                                    <td>'.$this->utilities->getShortText($maildetail->prs_pcode).'</td>
                                    <td align="center">'.$uom_view.'</td>
                                    <td align="center">'.$maildetail->prs_qty.'</td>
                                    <td align="center">'.$maildetail->prs_make.'</td>
                                    <td align="center">'.$maildetail->prs_cmt.'</td>
                                    <td align="center">'.$this->prs_master->categoryname($maildetail->prs_category).'</td>
                                    <td align="center">'.date('d-m-Y',strtotime($maildetail->prs_rdate)).'</td>    
                                </tr>';$j++;
                        }
                        

                $body.='</table>';
                $body.='<br><br>Regards,<br>';
                $body.='<em>'.$this->employeedetails->getName($this->session->userdata("user_id")).'</em>';
                $body.='</body></html>';
                $mailArray=array('from'=>$from,'to'=>$to,'cc'=>$cc,'bcc'=>$bcc,'subject'=>$subject,'body'=>$body);
                //print_r($mailArray);
                $this->utilities->sendingmail($mailArray);		
                unset($to,$cc,$bcc,$subject,$body);
                 }
                 else{
                        $from=$this->employeedetails->getMailId($this->session->userdata("user_id"));
                        //$from="srikanth_p@medhaindia.com";   
                        //$to="srikanth_p@medhaindia.com";  
                        $to=$this->employeedetails->getMailId($ack_nosort->prs_createdby);
                        //$cc=$this->employeedetails->getMailId($ack_nosort->prs_createdby);
                        $cc='';
                        $subject='';
                        $subject='PRS '.$this->prs_master->getStatusValue($prs_status).' - '.$prs_ackno[$i];
                        $bcc='';
                        //$bcc='';
                        $body='';
                        $body.='<html><body style="background-color: #F8F8FF; ">';
                        $body.='<i>Dear Associate,</i><br /></br>';
                        $body.='PRS status is on <b>'.$this->prs_master->getStatusValue($prs_status).'</b>. Please find the comments <b>'.$prs_comment.'</b>';
                        
                        $body.='<table style="width:100%;">
                                    <tr><td align="center"><b>Project </b></td>';
                        if(!empty($ack_nosort->prs_verify)){  $body.='<td align="center"><b>Verified By</b></td>'; }
                          $body.='<td align="center"><b>Approved By</b></td></tr>';
                         $body.='<tr><td align="center">'.$this->prs_master->getprojectname($ack_nosort->prs_project).'</td>';
                         if(!empty($ack_nosort->prs_verify)){  $body.='<td align="center">'.$this->employeedetails->getName($ack_nosort->prs_verify).'</b></td>'; }
                         $body.='<td align="center">'.$this->employeedetails->getName($ack_nosort->prs_approve).'</td></tr></table>';
                          
                         $body.='<br /><table border="1" cellpadding="0" cellspacing="0">
                                    <tr  style="background-color: #e3e3e3;">
                                        <td align="center"><b>SL No</b></td>
                                        <td align="center"><b>Part Code</b></td>
                                        <td align="center"><b>Part Name</b></td>
                                        <td align="center"><b>UOM</b></td>
                                        <td align="center"><b>Qty</b></td>
                                        <td align="center"><b>Preferred Make/Manufacturer</b></td>
                                        <td align="center"><b>Remarks/Purpose</b></td>
                                        <td align="center"><b>Material Type </b></td>
                                        <td align="center"><b>Required Date</b></td></tr>';
                        $mail=$this->prs_master->getitemslist($prs_ackno[$i]);
                        $j=1;
                        foreach($mail as $maildetail){
                        $uom_view=$this->utilities->getUOMText($maildetail->prs_pcode);
                        if(empty($uom_view)){ $uom_view="NA"; }else{ $uom_view=$uom_view; }
                        $body.='<tr><td align="center">'.$j.'</td>
                                    <td align="center">'.$maildetail->prs_pcode.'</td>
                                    <td>'.$this->utilities->getShortText($maildetail->prs_pcode).'</td>
                                    <td align="center">'.$uom_view.'</td>
                                    <td align="center">'.$maildetail->prs_qty.'</td>
                                    <td align="center">'.$maildetail->prs_make.'</td>
                                    <td align="center">'.$maildetail->prs_cmt.'</td>
                                    <td align="center">'.$this->prs_master->categoryname($maildetail->prs_category).'</td>
                                    <td align="center">'.date('d-m-Y',strtotime($maildetail->prs_rdate)).'</td>    
                                </tr>';$j++;
                        }
                        

                $body.='</table>';
                $body.='<br><br>Regards,<br>';
                $body.='<em>'.$this->employeedetails->getName($this->session->userdata("user_id")).'</em>';
                $body.='</body></html>';
                $mailArray=array('from'=>$from,'to'=>$to,'cc'=>$cc,'bcc'=>$bcc,'subject'=>$subject,'body'=>$body);
                //print_r($mailArray);
                $this->utilities->sendingmail($mailArray);		
                unset($to,$cc,$bcc,$subject,$body);
                }
            }
        }       
        redirect('inbox/prs/prsverify');
    }
    function prschange(){
        $data['title']="PRS Edit";
        $data['empcode']=$this->session->userdata("user_id");
        $data['employeedetails']=$this->employeedetails->getEmployeeName($this->session->userdata("user_id"));
        $data['empDept']=  $this->employeedetails->getDept($this->session->userdata("user_id"));
        $data['navigationmenu']=$this->navigationmenu->navigationTabs();        
        $this->load->view('header',$data);
        
        $titleData['title']="PRS Edit";
        $this->load->view('title',$titleData);
        
        $getAdminList=$this->prs_master->getinuserlist('4,5'); //to get all records under HEAD  from db
           $nav_tools['tr']="";$i=1;
       foreach($getAdminList as $list)
        {
           //if($list->prs_status =='4'){ $prs_status="Reverted"; }else{ $prs_status="Hold"; }
            $nav_tools['tr'].="<tr>
                <td>$i<br/><a  href='".base_url()."/index.php/prs/prs_uview/".$list->prs_ackno."/'>View</a></td>
                <td><a class='fancybox fancybox.ajax' href='".base_url()."/index.php/prs/history/".$list->prs_ackno."'>".$list->prs_ackno."</a></td>
                <td>".$this->prs_master->getprojectname($list->prs_project)."</td>    
                <td>".$this->prs_master->getStatusValue($list->prs_status)."</td>
                <td>".$this->prs_master->gethistorylist($list->prs_ackno,$list->prs_status)."</td>     
                <td>".date('d-m-Y H:i:s',strtotime($list->timestamp))."</td>
                </tr>";
            
            $i++;
        } //end of foreach loop
        
        if($this->session->userdata("user_id")!=''){
            $this->load->view('prs_user_view',$nav_tools);
        }else{
            $this->load->view('error');
        }
        $this->load->view('footer');
    }
    function prs_uview(){
        $data['title']="PRS Edit";
        $data['empcode']=$this->session->userdata("user_id");
        $data['employeedetails']=$this->employeedetails->getEmployeeName($this->session->userdata("user_id"));
        $data['empDept']=  $this->employeedetails->getDept($this->session->userdata("user_id"));
        $data['navigationmenu']=$this->navigationmenu->navigationTabs();        
        $this->load->view('header',$data);
        
        $titleData['title']="PRS Edit";
        $this->load->view('title',$titleData);
        $prs_ackno=$this->uri->segment(3);
        $nav_tools['prs_ackno']=$prs_ackno;
        
        $getAdminList=$this->prs_master->getitemslist($prs_ackno); //to get all records under HEAD  from db
        $nav_tools['tr']="";$i=1;
       foreach($getAdminList as $list)
        {
           
           if(!empty($list->prs_dsheet)){ $prs_dsheet="<a id='prs_dlink".$i."' href='".base_url()."/index.php/prs/attachmentdwn/".$list->prs_dsheet."'>Attachment</a>"; }else{ $prs_dsheet="-";}
           if(!empty($list->prs_esheet)){ $prs_esheet="<a id='prs_elink".$i."' href='".base_url()."/index.php/prs/attachmentdwn/".$list->prs_esheet."'>Attachment</a>"; }else{ $prs_esheet="-";}
             
           
            $nav_tools['tr'].="<tr>
                <td>$i
                <input type='hidden' id='prs_item_id' name='prs_item_id[]' value='".$list->prs_item_id."'>
                <input  type='hidden' id='prs_ackno".$i."' name='prs_ackno".$i."' value='".$list->prs_ack."'/><br/></td>
                <td><a class='fancybox fancybox.ajax' href='".base_url()."/index.php/prs/history/".$list->prs_ack."'>".$list->prs_ack."</a></td>
                <td>".$list->prs_pcode."</td>
                <td>".$this->utilities->getShortText($list->prs_pcode)."</td>
                <td>".$this->utilities->getUOMText($list->prs_pcode)."</td>    
                <td><input type='text' id='prs_qty' name='prs_qty[]' value='".$list->prs_qty."' /></td>
                <td><input type='text' id='prs_make' name='prs_make[]' value='".$list->prs_make."' /></td>
                <td>".$list->prs_cost."</td>
                <td>".$this->prs_master->categoryname($list->prs_category)."</td>
                <td>".$list->prs_rdate."</td> 
                <td><input hidden type='file' id='prs_dsheet".$i."' name='prs_dsheet".$i."' size='2'/>
                    $prs_dsheet
                 <span id='unitremove".$i."' onclick='removedsheet(".$i.")' style='font-size: 12px; color: red; float:right;'>
                 <img src='".base_url()."/public/images/onebit_33.png' class='cursor_pointer'  width='15' height='15'/></span></td>
                <td><input hidden type='file' id='prs_esheet".$i."' name='prs_esheet".$i."' size='2'/>
                 $prs_esheet
                 <span id='unitremove".$i."' onclick='removeesheet(".$i.")' style='font-size: 12px; color: red; float:right;'>
                 <img src='".base_url()."/public/images/onebit_33.png' class='cursor_pointer'  width='15' height='15'/></span></td>
                </tr>";
            
            $i++;
        } //end of foreach loop
        
        if($this->session->userdata("user_id")!=''){
            $this->load->view('prs_uedit',$nav_tools);
        }else{
            $this->load->view('error');
        }
         $this->load->view('footer');
    }
    function prs_uedit(){
        $prs_status='0';
        
        $dep=$this->employeedetails->getDeptCode($this->session->userdata("user_id"));
        if($dep==1212){  $prs_status='2';  }
        else{
        
        $r_id=$this->employeedetails->getMgrId($this->session->userdata("user_id"));
        $r_role=$this->employeedetails->getAssRole($r_id);
        
        if($r_role=="HEAD" || $r_role=="MD" || $r_role=="DR" || $r_role=="CHAI"){
         $prs_status='2';
        }
        elseif($r_role=="TL"){ 
            
            $r_id1=$this->employeedetails->getMgrId($r_id);
            $r_role1=$this->employeedetails->getAssRole($r_id1);
            if($r_role1=="HEAD" || $r_role1=="MD" || $r_role1=="DR" || $r_role1=="CHAI")
            {
            $prs_status='2';
            }
            elseif($r_role1=="HOD"){
                $prs_status='1';
            }
            elseif($r_role1=="GL")
            {
             $r_id3=$this->employeedetails->getMgrId($r_id1);
             $r_role3=$this->employeedetails->getAssRole($r_id3);
             if($r_role3=="HEAD" || $r_role3=="MD" || $r_role3=="DR" || $r_role3=="CHAI")
             { 
                 $prs_status='2'; 
             }
             elseif($r_role3=='HOD'){
                $prs_status='1';
             }
            }
        }
        
        elseif($r_role=="GL")
        {
             $r_id3=$this->employeedetails->getMgrId($r_id);
             $r_role3=$this->employeedetails->getAssRole($r_id3);
             if($r_role3=="HEAD" || $r_role3=="MD" || $r_role3=="DR" || $r_role3=="CHAI")
             { 
                 $prs_status='2';  
             }
             elseif($r_role3=='HOD'){
                $prs_status='1';
             }
        }
        elseif($r_role=="HOD"){
            $prs_status='1';
        }
     }
        //echo $prs_status;exit();
        $prs_item_id=$this->input->post('prs_item_id');
        $prs_ackno=$this->input->post('prs_ackno');
        $prs_qty=$this->input->post('prs_qty');
        $prs_make=$this->input->post('prs_make');
         
        //$prs_status=$this->input->post('prs_status');
        
        for($i=0;$i<count($prs_item_id);$i++){ //$dynamic_array=array();
            $l=$i+1;    //print_r($_FILES);
        if(@$_FILES['prs_dsheet'.$l]['name']!=''){ 
            $pdfpath=getcwd().'/application/views/attachments/DRAWING/PRS';
            $config['upload_path']=$pdfpath;
            $config['allowed_types']='*';
            $config['max_size'] = '100000';
            $this->load->library('upload',$config);
            $this->upload->initialize($config);

            $field_name = "prs_dsheet".$l;
            
            $this->upload->do_upload($field_name);
            $file_data=$this->upload->data();
            $prs_dsheet=$file_data['file_name'];
            
            }else{ 
                $prs_dsheet="";
            }
            
         if(@$_FILES['prs_esheet'.$l]['name']!=''){ 
            $pdfpath=getcwd().'/application/views/attachments/DRAWING/PRS';
            $config['upload_path']=$pdfpath;
            $config['allowed_types']='*';
            $config['max_size'] = '100000';
            $this->load->library('upload',$config);
            $this->upload->initialize($config);

            $field_name = "prs_esheet".$l;
            
            $this->upload->do_upload($field_name);
            $file_data=$this->upload->data();
            $prs_esheet=$file_data['file_name'];
            }else{
                $prs_esheet="";
            }
            
            $post_array=array('prs_esheet'=>$prs_esheet,
                              'prs_qty'=>$prs_qty[$i],
                              'prs_make'=>$prs_make[$i],
                              'prs_dsheet'=>$prs_dsheet);
            if(empty($prs_esheet)){
                array_shift($post_array);
            }
            if(empty($prs_dsheet)){
                array_pop($post_array);
            }//print_r($post_array);
            if(!empty($post_array)){  $this->prs_master->updateitems($post_array,$prs_item_id[$i]); }
        }
        $update_main=array('prs_status'=>$prs_status);
        $this->prs_master->updatemain($update_main,$prs_ackno);
        redirect('prs/prschange');
    }
    function deleteFile()
    {   $prs_item_id=$this->uri->segment(4);
        $this->prs_master->deleteFile($prs_item_id);
    }
    function attachmentdwn()
    {
        $file=$this->uri->segment(4);
        $this->load->helper('download');
        $path=file_get_contents(getcwd().'/application/views/attachments/DRAWING/PRS/'.$file);
        force_download('Attachment'.".".substr($file,-3),$path);//force_download($file,$path);
    }/*
    function prsreport()
    { 
        $data['title']="Drawing Report";
        $data['empcode']=$this->session->userdata("user_id");
        $data['employeedetails']=$this->employeedetails->getEmployeeName($this->session->userdata("user_id"));
        $data['empDept']=  $this->employeedetails->getDept($this->session->userdata("user_id"));
        $data['navigationmenu']=$this->navigationmenu->navigationTabs();
        $this->load->view('header',$data);
        
        $titleData['title']="Drawing Report";
        $this->load->view('title',$titleData);
        
        $nav_tools['tr']="";
        
        
        if($this->input->post('fromdate')!=''){
            $nav_tools['fromdate']=  $this->utilities->getDateTextField('fromdate',$this->utilities->getDateFormat($this->input->post('fromdate'),"-","-"));
        }else{
            $nav_tools['fromdate']=  $this->utilities->getDateTextField('fromdate','');
        }
        if($this->input->post('todate')!=''){
            $nav_tools['todate']=  $this->utilities->getDateTextField('todate',$this->utilities->getDateFormat($this->input->post('todate'),"-","-"));
        }else{
            $nav_tools['todate']=  $this->utilities->getDateTextField('todate','');
        }
        $nav_tools['project']=  $this->utilities->selectionBox(
                array('select_name'=>'project',
                    'select_id'=>'project',
                    'select_width'=>150,
                    'select_size'=>3,
                    'select_multiple'=>false,
                    'tables'=>array(0=>'projects'),
                    'table_fields'=>array(array('projects','project_no'),
                      array('projects','project')),
                    'default_condition'=>'projects.`delete1`="0" and projects.`ecm_sts`="ECM" ',
                    'condition'=>' ',
                    'order_by'=>array(array('projects','project','ASC')),
                    'search'=>false,
                    'search_fields'=>'',
                    'selected_value'=>$this->input->post('project'),
                    'debug'=>false,
                    'required'=>''));
        $nav_tools['category']=  $this->utilities->selectionBox(
                array('select_name'=>'category',
                    'select_id'=>'category',
                    'select_width'=>150,
                    'select_size'=>3,
                    'select_multiple'=>false,
                    'tables'=>array(0=>'drawing_category'),
                    'table_fields'=>array(array('drawing_category','category'),
                      array('drawing_category','categoryname')),
                    'default_condition'=>'drawing_category.`delete`="0"',
                    'condition'=>' ',
                    'order_by'=>array(array('drawing_category','categoryname','ASC')),
                    'search'=>false,
                    'search_fields'=>'',
                    'selected_value'=>$this->input->post('category'),
                    'debug'=>false,
                    'required'=>''));
        $auth=0;
           $nav_tools['empcode']=$this->input->post('emp_code');
           $nav_tools['sizetype']=$this->input->post('sizetype');
           $nav_tools['ref']=$this->input->post('ref');
           $nav_tools['final']=$this->input->post('final');
           $nav_tools['createrstatus']=$this->input->post('createrstatus');
           $nav_tools['checkerstatus']=$this->input->post('checkerstatus');
           $nav_tools['approverstatus']=$this->input->post('approverstatus');
           $nav_tools['totstatus']=$this->input->post('totstatus');
           $nav_tools['field']="createrstatus";
           $createrstatus="createrstatus";
           
           $records=10;
        $nav_tools['records']=$records;
        $sel=$this->input->post('page');
        $limit=  $this->input->post('limitval');
        
        if($this->uri->segment(3)=='show'){
            $limit=0;$sel='';
        }else if($this->uri->segment(3)=='prev'){        
            $limit=$limit-$records;$sel=$limit/$records;
        }else if($this->uri->segment(3)=='next'){       
            $limit=$limit+$records;$sel=$limit/$records;
        }else if($this->uri->segment(3)=='pageselection'){            
         $limit=$sel*$records;
        }
        
        if($sel==''){
            $nav_tools['sel']=$limit+1;
        }else{            
            $nav_tools['sel']=$sel*$records;
        }
        
        $page=$records;
        
           $getAdminList=$this->drawing_master->getreport($records,$limit);
           
        $i=1;
        foreach($getAdminList as $list)
        { 
            $nav_tools['tr'].="<tr>
                <td>".$list->unit_no."</td>
                <td title='".$list->drawingname."'><a class='fancybox fancybox.ajax' href='".base_url()."/index.php/drawing/history/".$list->drawingid."'>".substr($list->drawingname, 0, 20)."</a></td>
                <td>".$list->projectname."</td>        
                <td>".$cat_list->categoryname."</td>
                <td>".$list->size."</td>
                <td>".$list->stdpart."</td>
                <td>".$list->final."</td>
                <td>".$list->sapfinal."</td>
                <td><input type='checkbox' id='crecter' name='crecter[]' ".$createrstatus." disabled  /></td>  
                <td><input type='checkbox' id='checker' name='checker[]' ".$checkerstatus." disabled  /></td>
                <td><input type='checkbox' id='approver' name='approver[]' ".$approverstatus." disabled  /></td>
                <td title='".$list->finallinkone."'><a href='".base_url()."/index.php/drawing/downloadfile/".$list->drawingid."'>".substr(strtolower($list->finallinkone),0,20)."</a></td>
                <td title='".$list->finallinktwo."'><a href='".base_url()."/index.php/drawing/downloaddwg/".$list->drawingid."'>".substr(strtolower($list->finallinktwo),0,20)."</a></td>
                <td>".$file_name."</td>
                <td>".$list->version_no."</td>
                <td>".$list->release_no."</td>
                <td><input type='checkbox' id='checker' name='checker[]' ".$totstatus." disabled  /></td>
               
</tr>";
            
            $i++;
        }
        
        $nav_tools['limit']=$limit;
        $tot=$this->drawing_master->record_count('drawing_entry');
        $nav_tools['tot']=$this->drawing_master->record_count('drawing_entry');                             
        $i=1;
        $nav_tools['selecttot']='<option value="">'.$i.'</option>';
        while($page<$tot)
        {
            if($i==$sel){
                $nav_tools['selecttot'].="<option value='".$i."' selected='selected'>".($i+1)."</option>";
            }else{
                $nav_tools['selecttot'].="<option value='".$i."'>".($i+1)."</option>";
            }
            $i++;$page=$page+$records;
        }
        $nav_tools['total']=$i-1;
        $nav_tools['table_cnt']=$tot/$records;
        
        $getcode=$this->employeedetails->getDeptCode($this->session->userdata("user_id"));
        if($getcode == '1220' || $getcode == '1211'  || $getcode == '1307' || $getcode == '1318'  || $getcode == '1319' || $getcode == '1320' ){
            $this->load->view('drawingreport',$nav_tools);
        }else{
            $this->load->view('error');
        }
      $this->load->view('footer');
    }*/
    function prsmaterial(){
        $data['title']="PRS List";
        $data['empcode']=$this->session->userdata("user_id");
        $data['employeedetails']=$this->employeedetails->getEmployeeName($this->session->userdata("user_id"));
        $data['empDept']=  $this->employeedetails->getDept($this->session->userdata("user_id"));
        $data['navigationmenu']=$this->navigationmenu->navigationTabs();        
        $this->load->view('header',$data);
        
        $titleData['title']="PRS List";
        $this->load->view('title',$titleData);
        
           $getAdminList=$this->prs_master->getinuserlist('3'); //to get all records under HEAD  from db
           $nav_tools['tr']="";$i=1;
       foreach($getAdminList as $list)
        {
           if(!empty($list->prs_verify)){ $prs_verify=$this->employeedetails->getName($list->prs_verify); }else{ $prs_verify="-";}
           if(!empty($list->prs_approve)){ $prs_approve=$this->employeedetails->getName($list->prs_approve); }else{ $prs_approve="-";}
            $nav_tools['tr'].="<tr>
                <td>$i<br/><a  href='".base_url()."/index.php/prs/prs_mview/".$list->prs_ackno."/'>View</a></td>
                <td><a class='fancybox fancybox.ajax' href='".base_url()."/index.php/prs/history/".$list->prs_ackno."'>".$list->prs_ackno."</a></td>
                <td>".$this->prs_master->getprojectname($list->prs_project)."</td>    
                <td>".$this->employeedetails->getName($list->prs_createdby)."</td>        
                <td>".$this->employeedetails->getDept($list->prs_createdby)."</td>
                <td>".$prs_verify."</td>
                <td>".$prs_approve."</td>
                <td>".date('d-m-Y H:i:s',strtotime($list->timestamp))."</td>
                </tr>";
            
            $i++;
        } //end of foreach loop
        
        if($this->session->userdata("user_id")!=''){
            $this->load->view('prs_material',$nav_tools);
        }else{
            $this->load->view('error');
        }
        $this->load->view('footer');
    }
    function prs_mview(){
        $data['title']="PRS Creation List";
        $data['empcode']=$this->session->userdata("user_id");
        $data['employeedetails']=$this->employeedetails->getEmployeeName($this->session->userdata("user_id"));
        $data['empDept']=  $this->employeedetails->getDept($this->session->userdata("user_id"));
        $data['navigationmenu']=$this->navigationmenu->navigationTabs();        
        $this->load->view('header',$data);
        
        $titleData['title']="PRS Creation List";
        $this->load->view('title',$titleData);
        $prs_ackno=$this->uri->segment(3);
        $nav_tools['prs_ackno']=$prs_ackno;
        
        $getAdminList=$this->prs_master->getitemslist($prs_ackno); //to get all records under HEAD  from db
        $nav_tools['tr']="";$i=1;
       foreach($getAdminList as $list)
        {
           if(!empty($list->prs_esheet)){ $prs_esheet="<a href='".base_url()."/index.php/prs/attachmentdwn/".$list->prs_esheet."'>Attachment</a>"; }else{ $prs_esheet="-";}
           if(!empty($list->prs_dsheet)){ $prs_dsheet="<a href='".base_url()."/index.php/prs/attachmentdwn/".$list->prs_dsheet."'>Attachment</a>"; }else{ $prs_dsheet="-";}
            
            $nav_tools['tr'].="<tr>
                <td>$i
                <input type='hidden' id='prs_item_id' name='prs_item_id[]' value='".$list->prs_item_id."'>
                <input  type='hidden' id='prs_ackno".$i."' name='prs_ackno".$i."' value='".$list->prs_ack."'/><br/></td>
                <td><a class='fancybox fancybox.ajax' href='".base_url()."/index.php/prs/history/".$list->prs_ack."'>".$list->prs_ack."</a></td>
                <td>".$list->prs_pcode."</td>
                <td>".$this->utilities->getShortText($list->prs_pcode)."</td>
                <td>".$this->utilities->getUOMText($list->prs_pcode)."</td>
                <td>".$list->prs_qty."</td>
                <td>".$list->prs_make."</td>
                <td>".$list->prs_cost."</td>
                <td>".$this->prs_master->categoryname($list->prs_category)."</td>
                <td>".date('d-m-Y',strtotime($list->prs_rdate))."</td> 
                <td>$prs_dsheet</td>
                <td>$prs_esheet</td>
                 </tr>";
            
            $i++;
        } //end of foreach loop
        if($this->session->userdata("user_id")!=''){
            $this->load->view('prs_medit',$nav_tools);
        }else{
            $this->load->view('error');
        }
         $this->load->view('footer');
    }
    function mailsend(){
        $data['title']="PRS Uplaod List";
        $data['empcode']=$this->session->userdata("user_id");
        $data['employeedetails']=$this->employeedetails->getEmployeeName($this->session->userdata("user_id"));
        $data['empDept']=  $this->employeedetails->getDept($this->session->userdata("user_id"));
        $data['navigationmenu']=$this->navigationmenu->navigationTabs(); 
        $this->load->view('header',$data);
        $titleData['title']="PRS Uplaod List";
        $this->load->view('title',$titleData);
        $nav_tools[]='';
        if($this->session->userdata("user_id")!=''){
            $this->load->view('prs_upload',$nav_tools);
        }else{
            $this->load->view('error');
        }
         $this->load->view('footer');
    }
    function prsflatfile()
    {
        $this->load->helper('download');

        $downloadArray=$this->prs_master->getflatfilelist();

        $string='';$array_ack_no=array();
        foreach($downloadArray as $fieldData)
        {
            $string.=$this->prs_master->getSuffixValue($fieldData->prs_doc_type)."\t";//Document Type
            $string.="\t";//Item Category
            $string.=$fieldData->prs_pcode."\t";//Material Code
            $string.=str_replace('-','',$fieldData->prs_rdate)."\t";//required date 
            $string.=$fieldData->prs_qty."\t";//Qty
            $string.=$fieldData->prs_createdby."\t";//Created By
            $string.=$this->prs_master->getprojectname($fieldData->prs_project)."\t";//Project No
            $string.=$fieldData->prs_ack."\t";//
            $string.="\r\n";
            
            $update_main=array('prs_status'=>'7');
            $update=$this->prs_master->updatemain($update_main,$fieldData->prs_ack);
            array_push($array_ack_no,$fieldData->prs_ack);
        }
        
        $count_array=array_values(array_unique($array_ack_no));
        for($n=0;$n<count($count_array);$n++){
            
            $history_array=array('prs_ackno'=>$count_array[$n],
                                 'prs_status'=>'7',
                                 'prs_associate'=>$this->session->userdata("user_id"),
                                 'prs_comment'=>'Downloaded');
            //print_r($history_array);
            $this->prs_master->inserthisNtry($history_array);
        }
        $path=getcwd().'/application/views/attachments/DRAWING/PRS';

        $filename="prsdata_".date('d_m_Y_H_i_s').".txt";

        force_download($filename, $string);

        if ( ! write_file($path.$filename, $string))
        {
            echo 'Unable to write the file';
        }else{
            echo '<b>File written';
        }
    }
    function insertUpload()
    {   
        $path=getcwd().'/application/views/attachments/DRAWING/PRS/Mail/';
        //if(!empty($path)){ unlink($path); }
        $config['upload_path'] = $path;
        $config['allowed_types'] = 'txt|TXT';
	$this->load->library('upload', $config);
        $this->upload->initialize($config);
        $field_name = "generate";
        $this->upload->do_upload($field_name);
        $file_data=$this->upload->data();
        $filename=$path.$file_data['file_name'];
        
        $file_rows=fopen($filename,'r');
        $details_Total=array();
        while(!feof($file_rows))
        {
            $details_Total[]=fgets($file_rows);
        }
        fclose($file_rows);
        $array_ack_no=array();
        $array_emp_no=array();
        for($j_row=0;$j_row<count($details_Total);$j_row++)
        {
            //print_r($details_Total[$j_row]);
            if($details_Total[$j_row]){ 
            $ack_no=$this->prs_master->updateprsno($details_Total[$j_row]);
            
            $history_array=array('prs_ackno'=>$ack_no,
                                 'prs_status'=>'8',
                                 'prs_associate'=>$this->session->userdata("user_id"),
                                 'prs_comment'=>'Uploaded');
            //print_r($history_array);
            $this->prs_master->inserthisNtry($history_array);
            
            array_push($array_ack_no,$ack_no);
            array_push($array_emp_no,$this->prs_master->getemplist($ack_no));
                }
            
        }
        //print_r($array_ack_no);
        //print_r($array_emp_no);
        
        if(count($array_emp_no)>0){ 
            $array_empno=array_values(array_unique($array_emp_no)); //will delete duplicate/repeated empcodes
                
                //loop for all empcode to send mail one by one
                for($k=0;$k<count($array_empno);$k++){ 
                $key=array();
                $arraymain=array_combine($array_ack_no,$array_emp_no); //combining empcodes and drawingid's
                
                //while loop check in empcode in array--($arraymain)
                
                while($uniquearr=current($arraymain)){
                        if($uniquearr==$array_empno[$k])
                            {
                            array_push($key,key($arraymain)); // pushing drawingid -- storing in one array variable 
                            }
                            next($arraymain);
                }
                        $keyvalues=join(',',$key);  //joining one or more ids with ',' separation like (1,2,5,10)
        
        //Mail sending
        
                    $from=$this->employeedetails->getMailId($this->session->userdata("user_id"));
                    //$to="srikanth_p@medhaindia.com";
                    $bcc='';
                    $cc="";
                    
                    //$from=$this->employeedetails->getMailId($this->session->userdata("user_id"));
                    $to=$this->employeedetails->getMailId($array_empno[$k]);
                    
                    $subject='PRS Creation Details';
                    
                    $body='';
                    $body.='<html><body>';
                    $body.='<i>Dear Sir/Madam,</i><br /></br>';
                    $body.='Please find the PRS Details';
                    $body.='<br /><br /><table border="1" cellpadding="0" cellspacing="0">
                    <tr style="background-color: #e3e3e3; ">
                    <td align="center"><b>SL No</b></td>
                    <td align="center"><b>Project</b></td>
                    <td align="center"><b>ACK No</b></td>
                    <td align="center"><b>PRS No</b></td>
                    </tr>';
            
        //$keyvalues=join(',',$array_value);
        $j='1';            
        $getFields_qry=$this->prs_master->getprssapno($this->session->userdata("user_id"));
        foreach($getFields_qry as $getFields){ 
            $body.='<tr style="background-color: white;">
                <td align="center">'.$j.'</td>
                <td align="center">'.$this->prs_master->getprojectname($getFields->prs_project).'</td>
                <td align="center">'.$getFields->prs_ackno.'</td>
                <td align="center">'.$getFields->prs_no_sap.'</td>
                </tr>'; $j++;
        }  //end of foreach loop
            
            
            $body.='</table>';
            $body.='</br>';
            $body.='<br><br>Thanks & Regards,<br>';
            $body.='<em>'.$this->employeedetails->getName($this->session->userdata("user_id")).'</em>';
            $body.='</body></html>';
            $mailArray=array('from'=>$from,'to'=>$to,'cc'=>$cc,'bcc'=>$bcc,'subject'=>$subject,'body'=>$body);
            $this->utilities->sendingmail($mailArray);
            //print_r($mailArray);
            unset($from,$to,$cc,$bcc,$subject,$body);
            } // end of for loop 
        }
        redirect('prs/prsmaterial/');
    }
    function prsreportall()
    { 
        $data['title']="Drawing Report";
        $data['empcode']=$this->session->userdata("user_id");
        $data['employeedetails']=$this->employeedetails->getEmployeeName($this->session->userdata("user_id"));
        $data['empDept']=  $this->employeedetails->getDept($this->session->userdata("user_id"));
        $data['navigationmenu']=$this->navigationmenu->navigationTabs();
        $this->load->view('header',$data);
        
        $titleData['title']="Drawing Report";
        $this->load->view('title',$titleData);
        
        $nav_tools['tr']="";
        
        
        if($this->input->post('fromdate')!=''){
            $nav_tools['fromdate']=  $this->utilities->getDateTextField('fromdate',$this->utilities->getDateFormat($this->input->post('fromdate'),"-","-"));
        }else{
            $nav_tools['fromdate']=  $this->utilities->getDateTextField('fromdate','');
        }
        if($this->input->post('todate')!=''){
            $nav_tools['todate']=  $this->utilities->getDateTextField('todate',$this->utilities->getDateFormat($this->input->post('todate'),"-","-"));
        }else{
            $nav_tools['todate']=  $this->utilities->getDateTextField('todate','');
        }
        $nav_tools['prs_project']=  $this->utilities->selectionBox(
                array('select_name'=>'prs_project',
                    'select_id'=>'prs_project',
                    'select_width'=>150,
                    'select_size'=>3,
                    'select_multiple'=>false,
                    'tables'=>array(0=>'projects'),
                    'table_fields'=>array(array('projects','project_no'),
                      array('projects','project')),
                    'default_condition'=>'projects.`delete1`="0" and projects.`ecm_sts`="ECM" ',
                    'condition'=>' ',
                    'order_by'=>array(array('projects','project','ASC')),
                    'search'=>false,
                    'search_fields'=>'',
                    'selected_value'=>$this->input->post('prs_project'),
                    'debug'=>false,
                    'required'=>''));
        
        $nav_tools['prs_status']=$this->utilities->selectionBox(
                array('select_name'=>'prs_status',
                    'select_id'=>'prs_status',
                    'select_width'=>150,
                    'select_size'=>3,
                    'select_multiple'=>false,
                    'tables'=>array(0=>'lom_sel_master'),
                    'table_fields'=>array(array('lom_sel_master','suffix'),
                      array('lom_sel_master','selection')),
                    'default_condition'=>'lom_sel_master.`delete1`="0" and `category`="106"',
                    'condition'=>'',
                    'order_by'=>array(array('lom_sel_master','selection','ASC')),
                    'search'=>false,
                    'search_fields'=>'',
                    'selected_value'=>$this->input->post('prs_status'),
                    'debug'=>false,
                    'disabled'=>false,
                    'required'=>''));
        $auth=0;
           $nav_tools['prs_createdby']=$this->input->post('prs_createdby');
           $nav_tools['prs_ackno']=$this->input->post('prs_ackno');
           $nav_tools['prs_no_sap']=$this->input->post('prs_no_sap');
           
           $records=10;
        $nav_tools['records']=$records;
        $sel=$this->input->post('page');
        $limit=  $this->input->post('limitval');
        
        if($this->uri->segment(3)=='show'){
            $limit=0;$sel='';
        }else if($this->uri->segment(3)=='prev'){        
            $limit=$limit-$records;$sel=$limit/$records;
        }else if($this->uri->segment(3)=='next'){       
            $limit=$limit+$records;$sel=$limit/$records;
        }else if($this->uri->segment(3)=='pageselection'){            
         $limit=$sel*$records;
        }
        
        if($sel==''){
            $nav_tools['sel']=$limit+1;
        }else{            
            $nav_tools['sel']=$sel*$records;
        }
        
        $page=$records;
        
           $getAdminList=$this->prs_master->getreport($records,$limit);
           
        $i=1;
        foreach($getAdminList as $list)
        { 
            $nav_tools['tr'].="<tr>
                <td>
                <a class='fancybox fancybox.ajax' href='".base_url()."/index.php/prs/history/".$list->prs_ackno."'>".$list->prs_ackno."</a>
                <br/><a  href='".base_url()."/index.php/prs/prs_report_view/".$list->prs_ackno."/'>View</a>
                </td>
                <td>$list->prs_no_sap</td>
                <td>".$this->prs_master->getprojectname($list->prs_project)."</td>        
                <td>".date('d-m-Y H:i:s',strtotime($list->timestamp))."</td>
                <td>".$this->employeedetails->getName($list->prs_createdby)."</td>        
                <td>".$this->employeedetails->getDept($list->prs_createdby)."</td>
                <td>".$this->employeedetails->getName($list->prs_verify)."</td>        
                <td>".$this->employeedetails->getName($list->prs_approve)."</td>    
                <td>".$this->prs_master->getStatusValue($list->prs_status)."</td>
</tr>";
            
            $i++;
        }
        
        $nav_tools['limit']=$limit;
        $tot=$this->prs_master->record_count('prs_main');
        $nav_tools['tot']=$this->prs_master->record_count('prs_main');                             
        $i=1;
        $nav_tools['selecttot']='<option value="">'.$i.'</option>';
        while($page<$tot)
        {
            if($i==$sel){
                $nav_tools['selecttot'].="<option value='".$i."' selected='selected'>".($i+1)."</option>";
            }else{
                $nav_tools['selecttot'].="<option value='".$i."'>".($i+1)."</option>";
            }
            $i++;$page=$page+$records;
        }
        $nav_tools['total']=$i-1;
        $nav_tools['table_cnt']=$tot/$records;
        
        if($this->session->userdata("user_id") !=''){
            $this->load->view('prsreportall',$nav_tools);
        }else{
            $this->load->view('error');
        }
      $this->load->view('footer');
    }
    function prs_report_view(){
        $data['title']="PRS Edit";
        $data['empcode']=$this->session->userdata("user_id");
        $data['employeedetails']=$this->employeedetails->getEmployeeName($this->session->userdata("user_id"));
        $data['empDept']=  $this->employeedetails->getDept($this->session->userdata("user_id"));
        $data['navigationmenu']=$this->navigationmenu->navigationTabs();        
        $this->load->view('header',$data);
        
        $titleData['title']="PRS View";
        $this->load->view('title',$titleData);
        $prs_ackno=$this->uri->segment(3);
        $nav_tools['prs_ackno']=$prs_ackno;
        
        $getAdminList=$this->prs_master->getitemslist($prs_ackno); //to get all records under HEAD  from db
        $nav_tools['tr']="";$i=1;
       foreach($getAdminList as $list)
        {
            if(!empty($list->prs_esheet)){ $prs_esheet="<a href='".base_url()."/index.php/prs/attachmentdwn/".$list->prs_esheet."'>Attachment</a>"; }else{ $prs_esheet="-";}
            if(!empty($list->prs_dsheet)){ $prs_dsheet="<a href='".base_url()."/index.php/prs/attachmentdwn/".$list->prs_dsheet."'>Attachment</a>"; }else{ $prs_dsheet="-";}
            
            $nav_tools['tr'].="<tr>
                <td>$i<br/></td>
                <td><a class='fancybox fancybox.ajax' href='".base_url()."/index.php/prs/history/".$list->prs_ack."'>".$list->prs_ack."</a></td>
                <td>".$list->prs_pcode."</td>
                <td>".$this->utilities->getShortText($list->prs_pcode)."</td>
                <td>".$this->utilities->getUOMText($list->prs_pcode)."</td>   
                <td>".$list->prs_qty."</td>
                <td>".$list->prs_make."</td>
                <td>".$list->prs_cost."</td>
                <td>".$this->prs_master->categoryname($list->prs_category)."</td>
                <td>".date('d-m-Y',strtotime($list->prs_rdate))."</td> 
                <td>".$prs_dsheet."</td>
                <td>".$prs_esheet."</td>
                </tr>";
            
            $i++;
        } //end of foreach loop
        
        if($this->session->userdata("user_id")!=''){
            $this->load->view('prs_report_view',$nav_tools);
        }else{
            $this->load->view('error');
        }
         $this->load->view('footer');
    }
    function prsreportview(){
        $data['title']="PRS List";
        $data['empcode']=$this->session->userdata("user_id");
        $data['employeedetails']=$this->employeedetails->getEmployeeName($this->session->userdata("user_id"));
        $data['empDept']=  $this->employeedetails->getDept($this->session->userdata("user_id"));
        $data['navigationmenu']=$this->navigationmenu->navigationTabs();        
        $this->load->view('header',$data);
        
        $titleData['title']="PRS List";
        $this->load->view('title',$titleData);
        
           $getAdminList=$this->prs_master->getinuserlist('3'); //to get all records under HEAD  from db
           $nav_tools['tr']="";$i=1;
       foreach($getAdminList as $list)
        {
           if(!empty($list->prs_verify)){ $prs_verify=$this->employeedetails->getName($list->prs_verify); }else{ $prs_verify="-";}
           if(!empty($list->prs_approve)){ $prs_approve=$this->employeedetails->getName($list->prs_approve); }else{ $prs_approve="-";}
            $nav_tools['tr'].="<tr>
                <td>$i<br/><a  href='".base_url()."/index.php/prs/prs_mview/".$list->prs_ackno."/'>View</a></td>
                <td><a class='fancybox fancybox.ajax' href='".base_url()."/index.php/prs/history/".$list->prs_ackno."'>".$list->prs_ackno."</a></td>
                <td>".$this->prs_master->getprojectname($list->prs_project)."</td>    
                <td>".$this->employeedetails->getName($list->prs_createdby)."</td>        
                <td>".$this->employeedetails->getDept($list->prs_createdby)."</td>
                <td>".$prs_verify."</td>
                <td>".$prs_approve."</td>
                <td>".date('d-m-Y H:i:s',strtotime($list->timestamp))."</td>
                </tr>";
            
            $i++;
        } //end of foreach loop
        
        if($this->session->userdata("user_id")!=''){
            $this->load->view('prs_material',$nav_tools);
        }else{
            $this->load->view('error');
        }
        $this->load->view('footer');
    }
    function history()
    {
        $nav_tools['tmain']="";
        $nav_tools['tr']="";
        $i=1;
        $prs_ackno=$this->uri->segment(3);
        $gethistory=$this->prs_master->gethistory($prs_ackno);
        
           foreach($gethistory as $list){
               
            $nav_tools['tr'].="<tr>
                <td>".$this->employeedetails->getName($list->prs_associate)."</td>
                <td>".$this->prs_master->getStatusValue($list->prs_status)."</td>
                <td>".$list->prs_comment."</td>
                <td>".date('d-m-Y H:i:s',strtotime($list->timestamp))."</td>
                </tr>";
            $i++;
        }
        $this->load->view('prs_history',$nav_tools);
    }
}

?>