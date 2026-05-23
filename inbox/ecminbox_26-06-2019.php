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
class ecminbox extends CI_Controller
{
    //put your code here
    function __construct() 
    {
        parent::__construct();
        $this->load->model('employeedetails',"",true);
        $this->load->model('inbox/ecm_db_model_inbox',"",true);
        $this->load->model('ecm_db_model',"",true);
          $this->load->model('leavedetails',"",true);
          $this->load->library('utilities');
          $this->load->library('form_validation');
          $this->load->library('navigationmenu');
          $this->load->model('inbox/header_model');
    }
    function ecmlist(){
    
    $data['title']="ME List";
        //$empcode=$this->employeedetails->getEmpcodeFromMd5($this->uri->segment(3));
        $empcode=$this->session->userdata("user_id");
        //$emp_ncrpty=$this->employeedetails->getMd5FromEmp($empcode);
        $data['empcode']=$empcode;
        $data['employeedetails']=$this->employeedetails->getEmployeeName($empcode);
        $data['empDept']=  $this->employeedetails->getDept($empcode);
        $data['navigationmenu']=$this->navigationmenu->navigationTabs();
        $this->load->view('header',$data);

        $titleData['title']="";
        $this->load->view('title',$titleData);
        
        
          $getAdminList=$this->ecm_db_model_inbox->getlist($empcode); //print_r($getAdminList);//to get all records under HOD  from db
          $nav_tools['hod']=$empcode;
          $i=0;$nav_tools['tr']=''; 
       foreach($getAdminList as $sub_list)
        {
            if(@$getAdminList[$i-1]->requestno == @$sub_list->requestno && $i !='0'){ }else{
            $getFields_qry=$this->ecm_db_model_inbox->getrequest($sub_list->requestno);
            foreach($getFields_qry as $list);
            $prjectdisplay="";     
            $getitemList=$this->ecm_db_model->getitemlist($sub_list->requestno,'4'); //to get all records under HOD  from db
            foreach($getitemList as $itemList){
            $projectassigned=array();
            $bert=explode(',',$itemList->header);
            for($qe=0;$qe<count($bert);$qe++){
                array_push($projectassigned,$this->employeedetails->getName($bert[$qe]));
                }
                $prjectdisplay.="<b>".$this->ecm_db_model->getprojectnamenew($itemList->itemcategory)."</b>  -  ".$this->ecm_db_model->getprojectnamenew($itemList->revno)."<br/>";
            }
            
            $targetdis=$this->ecm_db_model->gethistoryplanning(968,@$sub_list->requestno);
            foreach($targetdis as $targetdisli);//echo count($targetdis);
            if(count($targetdis)==0){ $td="PENDING"; }else{ $td=date('d-m-Y',strtotime(@$targetdisli->attachment));  }
            $stageofi="";
            $implement=$this->ecm_db_model->getstagesecr(@$sub_list->requestno);
            if($implement=='0'){
                $stageofi="NORMAL";
            }else{
                $stageofi="IMMEDIATE";
            }
            $status_ecr="";
            $targetdis=$this->ecm_db_model->getstatusecr(@$sub_list->requestno,968,0);
            if($targetdis=='0'){
                $status_ecr.="TARGET DATE PENDING<br/>";
            }
            
            // status report
            
            
            $reviewch=$this->ecm_db_model->getreviewcnt(@$sub_list->requestno);
            foreach($reviewch as $row);//print_r($reviewch);
            if(@$row->CNT=='0' || empty($reviewch)){
                $status_ecr.="ECR REVIEW PENDING<br/>";
            }else{
                
                $status_ecr.="ECR REVIEW COMPLETED<br/>".$this->ecm_db_model_inbox->getSelectionValue($row->reviewoutcome)."<br/>";
                
                if($row->reviewtype=='427'){
                    
                    if(@$row->reviewoutcome=='431' || @$row->reviewoutcome=='433'){
                    $extstatus=$this->ecm_db_model->getrejectstatus(@$sub_list->requestno,@$row->reviewid,460);//print_r($extstatus);
                    foreach($extstatus as $extstatuslist);
                    if(@$extstatuslist->userstatus=='464'){
                        $status_ecr.="UNDER UCP";
                    }elseif(@$extstatuslist->userstatus=='461'){
                        $status_ecr.="UCP RECEIVED";
                    }
                    }elseif(@$row->reviewoutcome=='432'){
                        $status_ecr.=date('d-m-Y',strtotime(@$row->holddate));
                    }elseif(@$row->reviewoutcome=='435'){
                        $status_ecr.="FURTHER REVIEW PENDING<br/>";
                    }elseif(@$row->reviewoutcome=='434' && @$row->ncstatus !='777777'){
                        $extstatus=$this->ecm_db_model->getecadstats('813',@$row->reviewid,@$sub_list->requestno,0);
                        if(@$extstatus=="1"){
                            $status_ecr.="DATA REQUIRED UNDER UCP<br/>";
                        }else{
                            $status_ecr.="DATA REQUIRED UCP RECEIVED<br/>";
                        }
                    }
                    $reviewoutcomesubdr=explode(',',@$row->reviewoutcomesub);
                    if(in_array('438',@$reviewoutcomesubdr)=='1'){ $status_ecr="";
                    $status_ecr.="ME ECAD  DESIGNER REVIEW PENDING";    
                    }
                }
                elseif(@$row->reviewtype=='492' || @$row->type=='513'){
                    $status_ecr="";$status_ecr.="ME ECAD  DESIGNER REVIEW COMPLETED<br/>".$this->ecm_db_model_inbox->getSelectionValue(@$row->reviewoutcome)."<br/>";
                    $extecadstatus=$this->ecm_db_model->getinitemlist5(@$sub_list->requestno,'489,490,491,488,512,513,514,552,561,562');
                    if(@$row->reviewoutcome=='495' && !empty($extecadstatus)){ 
                    $status_ecr.="ECAD POSTING PENDING";    
                    }
                    
                    $extecadstatusli=$this->ecm_db_model->getecadcnt(@$sub_list->requestno,1);
                    if(@$extecadstatusli  !='0'){
                        $status_ecr="";
                        $status_ecr.="UNDER ECAD";  
                    }
                    elseif(@$extecadstatusli=='0'){
                        $status_ecr="";
                        $extecadstatuslitr=$this->ecm_db_model->getecadcnt(@$sub_list->requestno,2);
                        if(@$extecadstatuslitr !='0'){
                            $status_ecr.="ECAD COMPLETED"; 
                        }
                        else{
                            $status_ecr.="LAYOUT UNDER VERIFICATION"; 
                        } 
                    }
                }
            }
            $cldd="";
            $cntdesigner=$this->ecm_db_model->getdesigncnt(@$sub_list->requestno);
            if(@$cntdesigner==1 && !empty($cntdesigner)){ $status_ecr="";
                $status_ecr="UNDER DESIGNER CLEARANCE";
                
            }
            if(@$cntdesigner==2 && !empty($cntdesigner)){ $status_ecr="";
                $status_ecr="DESIGNER CLEARANCE RECEIVED";
                $cldd='style="color:#33cc00;"';//ffff99
            }
            if(@$cntdesigner==3 && !empty($cntdesigner)){ $status_ecr="";
                $status_ecr="DESIGNER CLEARANCE RECEIVED";
                $cldd='style="color:#999900;"';// 
            }
            
            
            
            $cntplanndesigner3=$this->ecm_db_model->getplanningcnt(@$sub_list->requestno,3);
            if(@$cntplanndesigner3 !=0 && !empty($cntplanndesigner3)){ $status_ecr="";$cldd="";
                $status_ecr="RETURN TO ME FROM MATERIAL";
            }
            $cntplanndesigner2=$this->ecm_db_model->getplanningcnt(@$sub_list->requestno,2);
            if(@$cntplanndesigner2 !=0 && !empty($cntplanndesigner2)){ $status_ecr="";$cldd="";
                $status_ecr="RETURN TO ME FROM PLANNING";
            }
            $cntplanndesigner=$this->ecm_db_model->getplanningcnt(@$sub_list->requestno,1);
            if(@$cntplanndesigner !=0 && !empty($cntplanndesigner)){ $status_ecr="";$cldd="";
                $status_ecr="UNDER PLANNING IMPACT CLEARANCE";
            }
            $cntplanndesigner4=$this->ecm_db_model->getplanningcnt(@$sub_list->requestno,4);
            if(@$cntplanndesigner4 >=1 && !empty($cntplanndesigner4)){ $status_ecr="";$cldd="";
                $status_ecr="PLANNING IMPACT CLEARANCE RECEIVED";
                $cntplanndesigner=$this->ecm_db_model->getplanningcnt(@$sub_list->requestno,1);
                if(@$cntplanndesigner !=0 && !empty($cntplanndesigner)){ $status_ecr="";
                    $status_ecr="UNDER PLANNING IMPACT CLEARANCE";
                    $cldd='style="color:#999900;"';//
                }
            }
            
            $clcd="";  $clTd="";  
            $getiList=$this->ecm_db_model->getcolorcode($list->requestno,2);
            if(!empty($getiList)){ $clcd='style="background:#ccccff;"'; }
            
            $d2=date('d-m-Y');
                if((date('Y-m-d',strtotime(@$td)) < date('Y-m-d',strtotime($d2))) && @$td !='PENDING'){
                    $clTd='style="color:#ff66ff;"';
                }
                //echo @$getAdminList[$i-1]->requestno."--<br/>".@$sub_list->requestno;  
            
            $nav_tools['tr'].="<tr>
                <!--<td>".date('m',strtotime($list->date)).date('y',strtotime($list->date))." - ".$list->ecrno." - ".$this->ecm_db_model_inbox->getshortcutnameValue($list->descipline)."<br />
                    <a href='".base_url()."index.php/ecm/ecmrequest/".$list->requestno."'>View</a></td>-->

                <td ".@$clcd.">".date('m',strtotime($list->date)).date('y',strtotime($list->date))." - ".$list->ecrno." - ".$this->ecm_db_model_inbox->getshortcutnameValue($list->descipline)."<br />
                    <a href='".base_url()."index.php/ecm/ecmrequest/".$list->requestno."'>View</a></td>
                        
                <td>".$this->ecm_db_model_inbox->getSelectionValue($list->descipline)."</td>
                <td>".@$prjectdisplay."</td>
                <td>".$this->ecm_db_model_inbox->getSelectionValue($list->category)."</td>
                <td>".@$list->name_pcb."</td>    
                <td>".$list->reason."</td>    
                <td>".$this->employeedetails->getName($list->createdby)."</td>
                <td>".date('d-m-Y',strtotime($list->date))."</td>       	
                <td><font ".@$clTd.">".@$td."</font></td>
                <td>".@$stageofi."</td>
                <td><font ".@$cldd.">".@$status_ecr."</font></td>
                <td>".@join(',',@$projectassigned)."</td>
                    	
                </tr>";
            
            $i++;
           }
        } 
        if($empcode !=''){
            $this->load->view('inbox/ecmlistme',$nav_tools);//both alternate and alternate part view same
        }else{
            $this->load->view('error');
        }
    //}
     $this->load->view('footer');
    }
    function ecmdraft(){
    
    $data['title']="Draft List";
        //$empcode=$this->employeedetails->getEmpcodeFromMd5($this->uri->segment(3));
        $empcode=$this->session->userdata("user_id");
        //$emp_ncrpty=$this->employeedetails->getMd5FromEmp($empcode);
        $data['empcode']=$empcode;
        $data['employeedetails']=$this->employeedetails->getEmployeeName($empcode);
        $data['empDept']=  $this->employeedetails->getDept($empcode);
        $data['navigationmenu']=$this->navigationmenu->navigationTabs();
        $this->load->view('header',$data);

        $titleData['title']="Draft List";
        $this->load->view('title',$titleData);
        
          $getAdminList=$this->ecm_db_model_inbox->getrequeststatus('1'); //to get all records under HOD  from db
          $nav_tools['hod']=$empcode;
          $i=1;$nav_tools['tr']=''; 
       foreach($getAdminList as $list)
        {
           $nav_tools['tr'].="<tr>
                <td>".date('m',strtotime($list->date)).date('y',strtotime($list->date))." - ".$list->ecrno." - ".$this->ecm_db_model_inbox->getshortcutnameValue($list->descipline)."<br />
                    <a href='".base_url()."index.php/ecm/ecmdraftrequest/".$list->requestno."/0'>View</a></td>
                <td>".$this->ecm_db_model_inbox->getSelectionValue($list->category)."</td>
                <td>-</td>
                <td>".$this->ecm_db_model_inbox->getSelectionValue($list->descipline)."</td>
                <td>".@$list->name_pcb."</td><td>".$list->reason."</td>    
                <td>".$this->employeedetails->getName($list->createdby)."</td>
                <td>".date('d-m-Y',strtotime($list->date))."</td>
                <td>-</td>
                </tr>";
            
            $i++;
        } 
        if($empcode !=''){
            $this->load->view('inbox/ecmlist',$nav_tools);//both alternate and alternate part view same
        }else{
            $this->load->view('error');
        }
    //}
     $this->load->view('footer');
    }
    function ecmrejectlist(){
    
    $data['title']="ME List";
        //$empcode=$this->employeedetails->getEmpcodeFromMd5($this->uri->segment(3));
        $empcode=$this->session->userdata("user_id");
        //$emp_ncrpty=$this->employeedetails->getMd5FromEmp($empcode);
        $data['empcode']=$empcode;
        $data['employeedetails']=$this->employeedetails->getEmployeeName($empcode);
        $data['empDept']=  $this->employeedetails->getDept($empcode);
        $data['navigationmenu']=$this->navigationmenu->navigationTabs();
        $this->load->view('header',$data);

        $titleData['title']="";
        $this->load->view('title',$titleData);
        
          $getAdminList=$this->ecm_db_model_inbox->getrejectstatus(460,$empcode); //print_r($getAdminList);
          $nav_tools['hod']=$empcode;
          $i=1;$nav_tools['tr']=''; 
       foreach($getAdminList as $sub_list)
        {
            $getFields_qry=$this->ecm_db_model_inbox->getrequest($sub_list->requestno);
            foreach($getFields_qry as $list);
            
            $getFields_qryli=$this->ecm_db_model_inbox->getreviewiditemlist($sub_list->requestno,$sub_list->reviewid);//print_r();
            foreach($getFields_qryli as $listna);
            /*
            $nav_tools['tr'].="<tr>
                <td>".$list->requestno."<br />
                    <a href='".base_url()."index.php/ecm/ecmreject/".$list->requestno."/".$sub_list->hid."/".@$listna->reviewtype."'>View</a></td>        
                <td>".date('m',strtotime($list->date)).date('y',strtotime($list->date))." - ".$list->ecrno." - ".$this->ecm_db_model_inbox->getshortcutnameValue($list->descipline)."</td>
                <td>".$this->ecm_db_model_inbox->getSelectionValue($list->category)."</td>
                <td>".$this->ecm_db_model_inbox->getSelectionValue($list->descipline)."</td>
                <td>".$list->reason."</td>    
                <td>".$this->employeedetails->getName($list->createdby)."</td>
                <td>".date('d-m-Y',strtotime($list->date))."</td>       	
                </tr>";
            
            $i++;*/
            
            $prjectdisplay="";     
            $getitemList=$this->ecm_db_model->getitemlist($sub_list->requestno,'4'); //to get all records under HOD  from db
            foreach($getitemList as $itemList){
            $projectassigned=array();
            $bert=explode(',',$itemList->header);
            for($qe=0;$qe<count($bert);$qe++){
                array_push($projectassigned,$this->employeedetails->getName($bert[$qe]));
                }
                $prjectdisplay.="<b>".$this->ecm_db_model->getprojectnamenew($itemList->itemcategory)."</b>  -  ".$this->ecm_db_model->getprojectnamenew($itemList->revno)."<br/>";
            }
                
            $nav_tools['tr'].="<tr>
                <td>".date('m',strtotime($list->date)).date('y',strtotime($list->date))." - ".$list->ecrno." - ".$this->ecm_db_model_inbox->getshortcutnameValue($list->descipline)."
                    <br /><a href='".base_url()."index.php/ecm/ecmreject/".$list->requestno."/".$sub_list->hid."/".@$listna->reviewtype."'>View</a></td>
                <td>".$this->ecm_db_model_inbox->getSelectionValue($list->descipline)."</td>
                <td>".@$prjectdisplay."</td>
                <td>".$this->ecm_db_model_inbox->getSelectionValue($list->category)."</td>
                <td>".@$list->name_pcb."</td>    
                <td>".$list->reason."</td>    
                <td>".$this->employeedetails->getName($list->createdby)."</td>
                <td>".date('d-m-Y',strtotime($list->date))."</td>       	
                <td>".@join(',',@$projectassigned)."</td>       	
                </tr>";
            
            $i++;
            
            
        } 
        if($empcode !=''){
            $this->load->view('inbox/ecmlist',$nav_tools);//both alternate and alternate part view same
        }else{
            $this->load->view('error');
        }
    //}
     $this->load->view('footer');
    }
    function ecmlinerejectlist(){
    
    $data['title']="ME List";
        //$empcode=$this->employeedetails->getEmpcodeFromMd5($this->uri->segment(3));
        $empcode=$this->session->userdata("user_id");
        //$emp_ncrpty=$this->employeedetails->getMd5FromEmp($empcode);
        $data['empcode']=$empcode;
        $data['employeedetails']=$this->employeedetails->getEmployeeName($empcode);
        $data['empDept']=  $this->employeedetails->getDept($empcode);
        $data['navigationmenu']=$this->navigationmenu->navigationTabs();
        $this->load->view('header',$data);

        $titleData['title']="";
        $this->load->view('title',$titleData);
        
          $getAdminList=$this->ecm_db_model_inbox->getlinerejectstatus(460,$empcode); //print_r($getAdminList);
          $nav_tools['hod']=$empcode;
          $i=1;$nav_tools['tr']=''; 
       foreach($getAdminList as $sub_list)
        {
            $getFields_qry=$this->ecm_db_model_inbox->getrequest($sub_list->requestno);
            foreach($getFields_qry as $list);
            
            
            /*
            $nav_tools['tr'].="<tr>
                <td>".$list->requestno."<br />
                    <a href='".base_url()."index.php/ecm/ecmlinereject/".$list->requestno."/".$sub_list->hid."/".$sub_list->userstatus."'>View</a></td>        
                <td>".date('m',strtotime($list->date)).date('y',strtotime($list->date))." - ".$list->ecrno." - ".$this->ecm_db_model_inbox->getshortcutnameValue($list->descipline)."</td>
                <td>".$this->ecm_db_model_inbox->getSelectionValue($list->category)."</td>
                <td>".$this->ecm_db_model_inbox->getSelectionValue($list->descipline)."</td>
                <td>".$list->reason."</td>    
                <td>".$this->employeedetails->getName($list->createdby)."</td>
                <td>".date('d-m-Y',strtotime($list->date))."</td>       	
                </tr>";
            
            $i++;*/
            
            $prjectdisplay="";     
            $getitemList=$this->ecm_db_model->getitemlist($sub_list->requestno,'4'); //to get all records under HOD  from db
            foreach($getitemList as $itemList){
            $projectassigned=array();
            $bert=explode(',',$itemList->header);
            for($qe=0;$qe<count($bert);$qe++){
                array_push($projectassigned,$this->employeedetails->getName($bert[$qe]));
                }
                $prjectdisplay.="<b>".$this->ecm_db_model->getprojectnamenew($itemList->itemcategory)."</b>  -  ".$this->ecm_db_model->getprojectnamenew($itemList->revno)."<br/>";
            }
                
            $nav_tools['tr'].="<tr>
                <td>".date('m',strtotime($list->date)).date('y',strtotime($list->date))." - ".$list->ecrno." - ".$this->ecm_db_model_inbox->getshortcutnameValue($list->descipline)."
                    <br /><a href='".base_url()."index.php/ecm/ecmlinereject/".$list->requestno."/".$sub_list->hid."/".$sub_list->userstatus."'>View</a></td>
                <td>".$this->ecm_db_model_inbox->getSelectionValue($list->descipline)."</td>
                <td>".@$prjectdisplay."</td>
                <td>".$this->ecm_db_model_inbox->getSelectionValue($list->category)."</td>
                <td>".@$list->name_pcb."</td>    
                <td>".$list->reason."</td>    
                <td>".$this->employeedetails->getName($list->createdby)."</td>
                <td>".date('d-m-Y',strtotime($list->date))."</td>       	
                <td>".@join(',',@$projectassigned)."</td>       	
                </tr>";
            
            $i++;
            
            
        } 
        if($empcode !=''){
            $this->load->view('inbox/ecmlist',$nav_tools);//both alternate and alternate part view same
        }else{
            $this->load->view('error');
        }
    //}
     $this->load->view('footer');
    }
    function ecmbomlist(){
    
    $data['title']="ME List";
        //$empcode=$this->employeedetails->getEmpcodeFromMd5($this->uri->segment(3));
        $empcode=$this->session->userdata("user_id");
        //$emp_ncrpty=$this->employeedetails->getMd5FromEmp($empcode);
        $data['empcode']=$empcode;
        $data['employeedetails']=$this->employeedetails->getEmployeeName($empcode);
        $data['empDept']=  $this->employeedetails->getDept($empcode);
        $data['navigationmenu']=$this->navigationmenu->navigationTabs();
        $this->load->view('header',$data);

        $titleData['title']="";
        $this->load->view('title',$titleData);
        
          $getAdminList=$this->ecm_db_model_inbox->getbomstatus($empcode); //print_r($getAdminList);
          $nav_tools['hod']=$empcode;
          $i=1;$nav_tools['tr']=''; 
       foreach($getAdminList as $sub_list)
        {
            $getFields_qry=$this->ecm_db_model_inbox->getrequest($sub_list->requestno);
            foreach($getFields_qry as $list);
            
            
            /*
            $nav_tools['tr'].="<tr>
                <td>".$list->requestno."<br />
                    <a href='".base_url()."index.php/ecm/ecmbom/".$list->requestno."/".$sub_list->hid."/".$sub_list->userstatus."'>View</a></td>        
                <td>".date('m',strtotime($list->date)).date('y',strtotime($list->date))." - ".$list->ecrno." - ".$this->ecm_db_model_inbox->getshortcutnameValue($list->descipline)."</td>
                <td>".$this->ecm_db_model_inbox->getSelectionValue($list->category)."</td>
                <td>".$this->ecm_db_model_inbox->getSelectionValue($list->descipline)."</td>
                <td>".$list->reason."</td>    
                <td>".$this->employeedetails->getName($list->createdby)."</td>
                <td>".date('d-m-Y',strtotime($list->date))."</td>       	
                </tr>";
            
            $i++;*/
            
            $prjectdisplay="";     
            $getitemList=$this->ecm_db_model->getitemlist($sub_list->requestno,'4'); //to get all records under HOD  from db
            foreach($getitemList as $itemList){
            $projectassigned=array();
            $bert=explode(',',$itemList->header);
            for($qe=0;$qe<count($bert);$qe++){
                array_push($projectassigned,$this->employeedetails->getName($bert[$qe]));
                }
                $prjectdisplay.="<b>".$this->ecm_db_model->getprojectnamenew($itemList->itemcategory)."</b>  -  ".$this->ecm_db_model->getprojectnamenew($itemList->revno)."<br/>";
            }
                
            $nav_tools['tr'].="<tr>
                <td>".date('m',strtotime($list->date)).date('y',strtotime($list->date))." - ".$list->ecrno." - ".$this->ecm_db_model_inbox->getshortcutnameValue($list->descipline)."
                    <br /><a href='".base_url()."index.php/ecm/ecmbom/".$list->requestno."/".$sub_list->hid."/".$sub_list->userstatus."'>View</a></td>
                <td>".$this->ecm_db_model_inbox->getSelectionValue($list->descipline)."</td>
                <td>".@$prjectdisplay."</td>
                <td>".$this->ecm_db_model_inbox->getSelectionValue($list->category)."</td>
                <td>".$list->name_pcb."</td>    
                <td>".$list->reason."</td>    
                <td>".$this->employeedetails->getName($list->createdby)."</td>
                <td>".date('d-m-Y',strtotime($list->date))."</td>       	
                <td>".@join(',',@$projectassigned)."</td>       	
                </tr>";
            
            $i++;
        } 
        if($empcode !=''){
            $this->load->view('inbox/ecmlist',$nav_tools);//both alternate and alternate part view same
        }else{
            $this->load->view('error');
        }
    //}
     $this->load->view('footer');
    }
    function ecmproductionlist(){
    
    $data['title']="ME List";
        //$empcode=$this->employeedetails->getEmpcodeFromMd5($this->uri->segment(3));
        $empcode=$this->session->userdata("user_id");
        //$emp_ncrpty=$this->employeedetails->getMd5FromEmp($empcode);
        $data['empcode']=$empcode;
        $data['employeedetails']=$this->employeedetails->getEmployeeName($empcode);
        $data['empDept']=  $this->employeedetails->getDept($empcode);
        $data['navigationmenu']=$this->navigationmenu->navigationTabs();
        $this->load->view('header',$data);

        $titleData['title']="";
        $this->load->view('title',$titleData);
        
          $getAdminList=$this->ecm_db_model_inbox->getproductstatus(503,$this->employeedetails->getDeptCode($empcode)); //print_r($getAdminList);
          $nav_tools['hod']=$empcode;
          $i=1;$nav_tools['tr']=''; 
       foreach($getAdminList as $sub_list)
        {
            $getFields_qry=$this->ecm_db_model_inbox->getrequest($sub_list->requestno);
            foreach($getFields_qry as $list);
            
            /*
            $nav_tools['tr'].="<tr>
                <td>".$list->requestno."<br />
                    <a href='".base_url()."index.php/ecm/ecmprodfeedback/".$list->requestno."/".$sub_list->hid."/".$sub_list->userstatus."'>View</a></td>        
                <td>".date('m',strtotime($list->date)).date('y',strtotime($list->date))." - ".$list->ecrno." - ".$this->ecm_db_model_inbox->getshortcutnameValue($list->descipline)."</td>
                <td>".$this->ecm_db_model_inbox->getSelectionValue($list->category)."</td>
                <td>".$this->ecm_db_model_inbox->getSelectionValue($list->descipline)."</td>
                <td>".$list->reason."</td>    
                <td>".$this->employeedetails->getName($list->createdby)."</td>
                <td>".date('d-m-Y',strtotime($list->date))."</td>       	
                </tr>";
            
            $i++;*/
            $prjectdisplay="";     
            $getitemList=$this->ecm_db_model->getitemlist($sub_list->requestno,'4'); //to get all records under HOD  from db
            foreach($getitemList as $itemList){
            $projectassigned=array();
            $bert=explode(',',$itemList->header);
            for($qe=0;$qe<count($bert);$qe++){
                array_push($projectassigned,$this->employeedetails->getName($bert[$qe]));
                }
                $prjectdisplay.="<b>".$this->ecm_db_model->getprojectnamenew($itemList->itemcategory)."</b>  -  ".$this->ecm_db_model->getprojectnamenew($itemList->revno)."<br/>";
            }
                
            $nav_tools['tr'].="<tr>
                <td>".date('m',strtotime($list->date)).date('y',strtotime($list->date))." - ".$list->ecrno." - ".$this->ecm_db_model_inbox->getshortcutnameValue($list->descipline)."
                    <br /><a href='".base_url()."index.php/ecm/ecmprodfeedback/".$list->requestno."/".$sub_list->hid."/".$sub_list->userstatus."'>View</a></td>
                <td>".$this->ecm_db_model_inbox->getSelectionValue($list->descipline)."</td>
                <td>".@$prjectdisplay."</td>
                <td>".$this->ecm_db_model_inbox->getSelectionValue($list->category)."</td>
                <td>".$list->name_pcb."</td>    
                <td>".$list->reason."</td>    
                <td>".$this->employeedetails->getName($list->createdby)."</td>
                <td>".date('d-m-Y',strtotime($list->date))."</td>       	
                <td>".@join(',',@$projectassigned)."</td>       	
                </tr>";
            
            $i++;
        } 
        if($empcode !=''){
            $this->load->view('inbox/ecmlist',$nav_tools);//both alternate and alternate part view same
        }else{
            $this->load->view('error');
        }
    //}
     $this->load->view('footer');
    }
    function ecmplanninglist(){
    
    $data['title']="ME List";
        //$empcode=$this->employeedetails->getEmpcodeFromMd5($this->uri->segment(3));
        $empcode=$this->session->userdata("user_id");
        //$emp_ncrpty=$this->employeedetails->getMd5FromEmp($empcode);
        $data['empcode']=$empcode;
        $data['employeedetails']=$this->employeedetails->getEmployeeName($empcode);
        $data['empDept']=  $this->employeedetails->getDept($empcode);
        $data['navigationmenu']=$this->navigationmenu->navigationTabs();
        $this->load->view('header',$data);

        $titleData['title']="";
        $this->load->view('title',$titleData);
        
          $getAdminList=$this->ecm_db_model_inbox->getplanningstatus(504,$this->employeedetails->getDeptCode($empcode)); //print_r($getAdminList);
          $nav_tools['hod']=$empcode;
          $i=1;$nav_tools['tr']=''; 
       foreach($getAdminList as $sub_list)
        {
            $getFields_qry=$this->ecm_db_model_inbox->getrequest($sub_list->requestno);
            foreach($getFields_qry as $list);
            /*
            $nav_tools['tr'].="<tr>
                <td>".$list->requestno."<br />
                    <a href='".base_url()."index.php/ecm/ecmplanningdata/".$list->requestno."/".$sub_list->hid."/".$sub_list->lineitemno."'>View</a></td>        
                <td>".date('m',strtotime($list->date)).date('y',strtotime($list->date))." - ".$list->ecrno." - ".$this->ecm_db_model_inbox->getshortcutnameValue($list->descipline)."</td>
                <td>".$this->ecm_db_model_inbox->getSelectionValue($list->category)."</td>
                <td>".$this->ecm_db_model_inbox->getSelectionValue($list->descipline)."</td>
                <td>".$list->reason."</td>    
                <td>".$this->employeedetails->getName($list->createdby)."</td>
                <td>".date('d-m-Y',strtotime($list->date))."</td>       	
                </tr>";
            
            $i++;*/
            $prjectdisplay="";     
            $getitemList=$this->ecm_db_model->getitemlist($sub_list->requestno,'4'); //to get all records under HOD  from db
            foreach($getitemList as $itemList){
            $projectassigned=array();
            $bert=explode(',',$itemList->header);
            for($qe=0;$qe<count($bert);$qe++){
                array_push($projectassigned,$this->employeedetails->getName($bert[$qe]));
                }
                $prjectdisplay.="<b>".$this->ecm_db_model->getprojectnamenew($itemList->itemcategory)."</b>  -  ".$this->ecm_db_model->getprojectnamenew($itemList->revno)."<br/>";
            }
                
            $nav_tools['tr'].="<tr>
                <td>".date('m',strtotime($list->date)).date('y',strtotime($list->date))." - ".$list->ecrno." - ".$this->ecm_db_model_inbox->getshortcutnameValue($list->descipline)."
                    <br /><a href='".base_url()."index.php/ecm/ecmplanningdata/".$list->requestno."/".$sub_list->hid."/".$sub_list->lineitemno."'>View</a></td>
                <td>".$this->ecm_db_model_inbox->getSelectionValue($list->descipline)."</td>
                <td>".@$prjectdisplay."</td>
                <td>".$this->ecm_db_model_inbox->getSelectionValue($list->category)."</td>
                <td>".$list->name_pcb."</td>    
                <td>".$list->reason."</td>    
                <td>".$this->employeedetails->getName($list->createdby)."</td>
                <td>".date('d-m-Y',strtotime($list->date))."</td>       	
                <td>".@join(',',@$projectassigned)."</td>       	
                </tr>";
            
            $i++;
        } 
        if($empcode !=''){
            $this->load->view('inbox/ecmlist',$nav_tools);//both alternate and alternate part view same
        }else{
            $this->load->view('error');
        }
    //}
     $this->load->view('footer');
    }
    function ecmdesinerlist(){
    
    $data['title']="ME List";
        //$empcode=$this->employeedetails->getEmpcodeFromMd5($this->uri->segment(3));
        $empcode=$this->session->userdata("user_id");
        //$emp_ncrpty=$this->employeedetails->getMd5FromEmp($empcode);
        $data['empcode']=$empcode;
        $data['employeedetails']=$this->employeedetails->getEmployeeName($empcode);
        $data['empDept']=  $this->employeedetails->getDept($empcode);
        $data['navigationmenu']=$this->navigationmenu->navigationTabs();
        $this->load->view('header',$data);

        $titleData['title']="";
        $this->load->view('title',$titleData);
        
          $getAdminList=$this->ecm_db_model_inbox->ecmdesinerlist(524,$empcode); //print_r($getAdminList);
          $nav_tools['hod']=$empcode;
          $i=1;$nav_tools['tr']=''; 
       foreach($getAdminList as $sub_list)
        {
            $getFields_qry=$this->ecm_db_model_inbox->getrequest($sub_list->requestno);
            foreach($getFields_qry as $list);
            /*
            $nav_tools['tr'].="<tr>
                <td>".$list->requestno."<br />
                    <a href='".base_url()."index.php/ecm/ecmdesinerclearance/".$list->requestno."/".$sub_list->hid."/".$sub_list->lineitemno."'>View</a></td>        
                <td>".date('m',strtotime($list->date)).date('y',strtotime($list->date))." - ".$list->ecrno." - ".$this->ecm_db_model_inbox->getshortcutnameValue($list->descipline)."</td>
                <td>".$this->ecm_db_model_inbox->getSelectionValue($list->category)."</td>
                <td>".$this->ecm_db_model_inbox->getSelectionValue($list->descipline)."</td>
                <td>".$list->reason."</td>    
                <td>".$this->employeedetails->getName($list->createdby)."</td>
                <td>".date('d-m-Y',strtotime($list->date))."</td>       	
                </tr>";
            
            $i++;*/
            
            $prjectdisplay="";     
            $getitemList=$this->ecm_db_model->getitemlist($sub_list->requestno,'4'); //to get all records under HOD  from db
            foreach($getitemList as $itemList){
            $projectassigned=array();
            $bert=explode(',',$itemList->header);
            for($qe=0;$qe<count($bert);$qe++){
                array_push($projectassigned,$this->employeedetails->getName($bert[$qe]));
                }
                $prjectdisplay.="<b>".$this->ecm_db_model->getprojectnamenew($itemList->itemcategory)."</b>  -  ".$this->ecm_db_model->getprojectnamenew($itemList->revno)."<br/>";
            }
            $clcd="";    
            $getiList=$this->ecm_db_model->getcolorcode($list->requestno,2);
            if(!empty($getiList)){ $clcd='style="background:#ccccff;"'; }
            
            
            $nav_tools['tr'].="<tr>
                <td ".@$clcd.">".date('m',strtotime($list->date)).date('y',strtotime($list->date))." - ".$list->ecrno." - ".$this->ecm_db_model_inbox->getshortcutnameValue($list->descipline)."
                    <br /><a href='".base_url()."index.php/ecm/ecmdesinerclearance/".$list->requestno."/".$sub_list->hid."/".$sub_list->repeatid."'>View</a></td>
                <td>".$this->ecm_db_model_inbox->getSelectionValue($list->descipline)."</td>
                <td>".@$prjectdisplay."</td>
                <td>".$this->ecm_db_model_inbox->getSelectionValue($list->category)."</td>
                <td>".$list->name_pcb."</td>    
                <td>".$list->reason."</td>    
                <td>".$this->employeedetails->getName($list->createdby)."</td>
                <td>".date('d-m-Y',strtotime($list->date))."</td>       	
                <td>".@join(',',@$projectassigned)."</td>       	
                </tr>";
            
            $i++;
        } 
        if($empcode !=''){
            $this->load->view('inbox/ecmlist',$nav_tools);//both alternate and alternate part view same
        }else{
            $this->load->view('error');
        }
    //}
     $this->load->view('footer');
    }
    function ecmecadpostinglist(){
    
    $data['title']="ME List";
        //$empcode=$this->employeedetails->getEmpcodeFromMd5($this->uri->segment(3));
        $empcode=$this->session->userdata("user_id");
        //$emp_ncrpty=$this->employeedetails->getMd5FromEmp($empcode);
        $data['empcode']=$empcode;
        $data['employeedetails']=$this->employeedetails->getEmployeeName($empcode);
        $data['empDept']=  $this->employeedetails->getDept($empcode);
        $data['navigationmenu']=$this->navigationmenu->navigationTabs();
        $this->load->view('header',$data);

        $titleData['title']="";
        $this->load->view('title',$titleData);
        
          $getAdminList=$this->ecm_db_model_inbox->getplanningstatus(536,$this->employeedetails->getDeptCode($empcode)); //print_r($getAdminList);
          $nav_tools['hod']=$empcode;
          $i=1;$nav_tools['tr']=''; 
       foreach($getAdminList as $sub_list)
        {
            $getFields_qry=$this->ecm_db_model_inbox->getrequest($sub_list->requestno);
            foreach($getFields_qry as $list);
            /*
            $nav_tools['tr'].="<tr>
                <td>".$list->requestno."<br />
                    <a href='".base_url()."index.php/ecm/ecmecaddata/".$list->requestno."/".$sub_list->hid."/".$sub_list->repeatid."'>View</a></td>        
                <td>".date('m',strtotime($list->date)).date('y',strtotime($list->date))." - ".$list->ecrno." - ".$this->ecm_db_model_inbox->getshortcutnameValue($list->descipline)."</td>
                <td>".$this->ecm_db_model_inbox->getSelectionValue($list->category)."</td>
                <td>".$this->ecm_db_model_inbox->getSelectionValue($list->descipline)."</td>
                <td>".$list->reason."</td>    
                <td>".$this->employeedetails->getName($list->createdby)."</td>
                <td>".date('d-m-Y',strtotime($list->date))."</td>       	
                </tr>";
            
            $i++;*/
            
            $prjectdisplay="";     
            $getitemList=$this->ecm_db_model->getitemlist($sub_list->requestno,'4'); //to get all records under HOD  from db
            foreach($getitemList as $itemList){
            $projectassigned=array();
            $bert=explode(',',$itemList->header);
            for($qe=0;$qe<count($bert);$qe++){
                array_push($projectassigned,$this->employeedetails->getName($bert[$qe]));
                }
                $prjectdisplay.="<b>".$this->ecm_db_model->getprojectnamenew($itemList->itemcategory)."</b>  -  ".$this->ecm_db_model->getprojectnamenew($itemList->revno)."<br/>";
            }
                
            $nav_tools['tr'].="<tr>
                <td>".date('m',strtotime($list->date)).date('y',strtotime($list->date))." - ".$list->ecrno." - ".$this->ecm_db_model_inbox->getshortcutnameValue($list->descipline)."
                    <br /><a href='".base_url()."index.php/ecm/ecmecaddata/".$list->requestno."/".$sub_list->hid."/".$sub_list->repeatid."'>View</a></td>
                <td>".$this->ecm_db_model_inbox->getSelectionValue($list->descipline)."</td>
                <td>".@$prjectdisplay."</td>
                <td>".$this->ecm_db_model_inbox->getSelectionValue($list->category)."</td>
                <td>".$list->name_pcb."</td>    
                <td>".$list->reason."</td>    
                <td>".$this->employeedetails->getName($list->createdby)."</td>
                <td>".date('d-m-Y',strtotime($list->date))."</td>       	
                <td>".@join(',',@$projectassigned)."</td>       	
                </tr>";
            
            $i++;
        } 
        if($empcode !=''){
            $this->load->view('inbox/ecmlist',$nav_tools);//both alternate and alternate part view same
        }else{
            $this->load->view('error');
        }
    //}
     $this->load->view('footer');
    }
    function ecmidfdetails(){
    
    $data['title']="ME List";
        //$empcode=$this->employeedetails->getEmpcodeFromMd5($this->uri->segment(3));
        $empcode=$this->session->userdata("user_id");
        //$emp_ncrpty=$this->employeedetails->getMd5FromEmp($empcode);
        $data['empcode']=$empcode;
        $data['employeedetails']=$this->employeedetails->getEmployeeName($empcode);
        $data['empDept']=  $this->employeedetails->getDept($empcode);
        $data['navigationmenu']=$this->navigationmenu->navigationTabs();
        $this->load->view('header',$data);

        $titleData['title']="";
        $this->load->view('title',$titleData);
        
          $getAdminList=$this->ecm_db_model_inbox->getproductstatus(555,$this->employeedetails->getDeptCode($empcode)); //print_r($getAdminList);
          $nav_tools['hod']=$empcode;
          $i=1;$nav_tools['tr']=''; 
       foreach($getAdminList as $sub_list)
        {
            $getFields_qry=$this->ecm_db_model_inbox->getrequest($sub_list->requestno);
            foreach($getFields_qry as $list);
            /*
            $nav_tools['tr'].="<tr>
                <td>".$list->requestno."<br />
                    <a href='".base_url()."index.php/ecm/ecmidfdata/".$list->requestno."/".$sub_list->hid."/".$sub_list->repeatid."'>View</a></td>        
                <td>".date('m',strtotime($list->date)).date('y',strtotime($list->date))." - ".$list->ecrno." - ".$this->ecm_db_model_inbox->getshortcutnameValue($list->descipline)."</td>
                <td>".$this->ecm_db_model_inbox->getSelectionValue($list->category)."</td>
                <td>".$this->ecm_db_model_inbox->getSelectionValue($list->descipline)."</td>
                <td>".$list->reason."</td>    
                <td>".$this->employeedetails->getName($list->createdby)."</td>
                <td>".date('d-m-Y',strtotime($list->date))."</td>       	
                </tr>";
            
            $i++;*/
            
            $prjectdisplay="";     
            $getitemList=$this->ecm_db_model->getitemlist($sub_list->requestno,'4'); //to get all records under HOD  from db
            foreach($getitemList as $itemList){
            $projectassigned=array();
            $bert=explode(',',$itemList->header);
            for($qe=0;$qe<count($bert);$qe++){
                array_push($projectassigned,$this->employeedetails->getName($bert[$qe]));
                }
                $prjectdisplay.="<b>".$this->ecm_db_model->getprojectnamenew($itemList->itemcategory)."</b>  -  ".$this->ecm_db_model->getprojectnamenew($itemList->revno)."<br/>";
            }
                
            $nav_tools['tr'].="<tr>
                <td>".date('m',strtotime($list->date)).date('y',strtotime($list->date))." - ".$list->ecrno." - ".$this->ecm_db_model_inbox->getshortcutnameValue($list->descipline)."
                    <br /><a href='".base_url()."index.php/ecm/ecmidfdata/".$list->requestno."/".$sub_list->hid."/".$sub_list->repeatid."'>View</a></td>
                <td>".$this->ecm_db_model_inbox->getSelectionValue($list->descipline)."</td>
                <td>".@$prjectdisplay."</td>
                <td>".$this->ecm_db_model_inbox->getSelectionValue($list->category)."</td>
                <td>".$list->name_pcb."</td>    
                <td>".$list->reason."</td>    
                <td>".$this->employeedetails->getName($list->createdby)."</td>
                <td>".date('d-m-Y',strtotime($list->date))."</td>       	
                <td>".@join(',',@$projectassigned)."</td>       	
                </tr>";
            
            $i++;
        } 
        if($empcode !=''){
            $this->load->view('inbox/ecmlist',$nav_tools);//both alternate and alternate part view same
        }else{
            $this->load->view('error');
        }
    //}
     $this->load->view('footer');
    }
    function ecmecaddesignerdetails(){
    
    $data['title']="ME List";
        //$empcode=$this->employeedetails->getEmpcodeFromMd5($this->uri->segment(3));
        $empcode=$this->session->userdata("user_id");
        //$emp_ncrpty=$this->employeedetails->getMd5FromEmp($empcode);
        $data['empcode']=$empcode;
        $data['employeedetails']=$this->employeedetails->getEmployeeName($empcode);
        $data['empDept']=  $this->employeedetails->getDept($empcode);
        $data['navigationmenu']=$this->navigationmenu->navigationTabs();
        $this->load->view('header',$data);

        $titleData['title']="";
        $this->load->view('title',$titleData);
        
          $getAdminList=$this->ecm_db_model_inbox->ecmdesinerlist(535,$empcode); //print_r($getAdminList);
          $nav_tools['hod']=$empcode;
          $i=1;$nav_tools['tr']=''; 
       foreach($getAdminList as $sub_list)
        {
            $getFields_qry=$this->ecm_db_model_inbox->getrequest($sub_list->requestno);
            foreach($getFields_qry as $list);
            /*
            $nav_tools['tr'].="<tr>
                <td>".$list->requestno."<br />
                    <a href='".base_url()."index.php/ecm/ecmecaddesignerdetails/".$list->requestno."/".$sub_list->hid."/".$sub_list->repeatid."'>View</a></td>        
                <td>".date('m',strtotime($list->date)).date('y',strtotime($list->date))." - ".$list->ecrno." - ".$this->ecm_db_model_inbox->getshortcutnameValue($list->descipline)."</td>
                <td>".$this->ecm_db_model_inbox->getSelectionValue($list->category)."</td>
                <td>".$this->ecm_db_model_inbox->getSelectionValue($list->descipline)."</td>
                <td>".$list->reason."</td>    
                <td>".$this->employeedetails->getName($list->createdby)."</td>
                <td>".date('d-m-Y',strtotime($list->date))."</td>       	
                </tr>";
            
            $i++;*/
            
            $prjectdisplay="";     
            $getitemList=$this->ecm_db_model->getitemlist($sub_list->requestno,'4'); //to get all records under HOD  from db
            foreach($getitemList as $itemList){
            $projectassigned=array();
            $bert=explode(',',$itemList->header);
            for($qe=0;$qe<count($bert);$qe++){
                array_push($projectassigned,$this->employeedetails->getName($bert[$qe]));
                }
                $prjectdisplay.="<b>".$this->ecm_db_model->getprojectnamenew($itemList->itemcategory)."</b>  -  ".$this->ecm_db_model->getprojectnamenew($itemList->revno)."<br/>";
            }
                
            $nav_tools['tr'].="<tr>
                <td>".date('m',strtotime($list->date)).date('y',strtotime($list->date))." - ".$list->ecrno." - ".$this->ecm_db_model_inbox->getshortcutnameValue($list->descipline)."
                    <br /><a href='".base_url()."index.php/ecm/ecmecaddesignerdetails/".$list->requestno."/".$sub_list->hid."/".$sub_list->repeatid."'>View</a></td>
                <td>".$this->ecm_db_model_inbox->getSelectionValue($list->descipline)."</td>
                <td>".@$prjectdisplay."</td>
                <td>".$this->ecm_db_model_inbox->getSelectionValue($list->category)."</td>
                <td>".$list->name_pcb."</td>    
                <td>".$list->reason."</td>    
                <td>".$this->employeedetails->getName($list->createdby)."</td>
                <td>".date('d-m-Y',strtotime($list->date))."</td>       	
                <td>".@join(',',@$projectassigned)."</td>       	
                </tr>";
            
            $i++;
        } 
        if($empcode !=''){
            $this->load->view('inbox/ecmlist',$nav_tools);//both alternate and alternate part view same
        }else{
            $this->load->view('error');
        }
    //}
     $this->load->view('footer');
    }
    function planningfai(){
    
    $data['title']="ME List";
        //$empcode=$this->employeedetails->getEmpcodeFromMd5($this->uri->segment(3));
        $empcode=$this->session->userdata("user_id");
        //$emp_ncrpty=$this->employeedetails->getMd5FromEmp($empcode);
        $data['empcode']=$empcode;
        $data['employeedetails']=$this->employeedetails->getEmployeeName($empcode);
        $data['empDept']=  $this->employeedetails->getDept($empcode);
        $data['navigationmenu']=$this->navigationmenu->navigationTabs();
        $this->load->view('header',$data);

        $titleData['title']="";
        $this->load->view('title',$titleData);
        
          $getAdminList=$this->ecm_db_model_inbox->getplanningstatus(600,$this->employeedetails->getDeptCode($empcode)); //print_r($getAdminList);
          $nav_tools['hod']=$empcode;
          $i=1;$nav_tools['tr']=''; 
       foreach($getAdminList as $sub_list)
        {
            $getFields_qry=$this->ecm_db_model_inbox->getrequest($sub_list->requestno);
            foreach($getFields_qry as $list);
            /*
            $nav_tools['tr'].="<tr>
                <td>".$list->requestno."<br />
                    <a href='".base_url()."index.php/ecm/planningfai/".$list->requestno."/".$sub_list->hid."/'>View</a></td>        
                <td>".date('m',strtotime($list->date)).date('y',strtotime($list->date))." - ".$list->ecrno." - ".$this->ecm_db_model_inbox->getshortcutnameValue($list->descipline)."</td>
                <td>".$this->ecm_db_model_inbox->getSelectionValue($list->category)."</td>
                <td>".$this->ecm_db_model_inbox->getSelectionValue($list->descipline)."</td>
                <td>".$list->reason."</td>    
                <td>".$this->employeedetails->getName($list->createdby)."</td>
                <td>".date('d-m-Y',strtotime($list->date))."</td>       	
                </tr>";
            
            $i++;*/
            $prjectdisplay="";     
            $getitemList=$this->ecm_db_model->getitemlist($sub_list->requestno,'4'); //to get all records under HOD  from db
            foreach($getitemList as $itemList){
            $projectassigned=array();
            $bert=explode(',',$itemList->header);
            for($qe=0;$qe<count($bert);$qe++){
                array_push($projectassigned,$this->employeedetails->getName($bert[$qe]));
                }
                $prjectdisplay.="<b>".$this->ecm_db_model->getprojectnamenew($itemList->itemcategory)."</b>  -  ".$this->ecm_db_model->getprojectnamenew($itemList->revno)."<br/>";
            }
                
            $nav_tools['tr'].="<tr>
                <td>".date('m',strtotime($list->date)).date('y',strtotime($list->date))." - ".$list->ecrno." - ".$this->ecm_db_model_inbox->getshortcutnameValue($list->descipline)."
                    <br /><a href='".base_url()."index.php/ecm/planningfai/".$list->requestno."/".$sub_list->hid."/'>View</a></td>
                <td>".$this->ecm_db_model_inbox->getSelectionValue($list->descipline)."</td>
                <td>".@$prjectdisplay."</td>
                <td>".$this->ecm_db_model_inbox->getSelectionValue($list->category)."</td>
                <td>".$list->name_pcb."</td>    
                <td>".$list->reason."</td>    
                <td>".$this->employeedetails->getName($list->createdby)."</td>
                <td>".date('d-m-Y',strtotime($list->date))."</td>       	
                <td>".@join(',',@$projectassigned)."</td>       	
                </tr>";
            
            $i++;
        } 
        if($empcode !=''){
            $this->load->view('inbox/ecmlist',$nav_tools);//both alternate and alternate part view same
        }else{
            $this->load->view('error');
        }
    //}
     $this->load->view('footer');
    }
    function planningfaisap(){
    
    $data['title']="ME List";
        //$empcode=$this->employeedetails->getEmpcodeFromMd5($this->uri->segment(3));
        $empcode=$this->session->userdata("user_id");
        //$emp_ncrpty=$this->employeedetails->getMd5FromEmp($empcode);
        $data['empcode']=$empcode;
        $data['employeedetails']=$this->employeedetails->getEmployeeName($empcode);
        $data['empDept']=  $this->employeedetails->getDept($empcode);
        $data['navigationmenu']=$this->navigationmenu->navigationTabs();
        $this->load->view('header',$data);

        $titleData['title']="";
        $this->load->view('title',$titleData);
        
          $getAdminList=$this->ecm_db_model_inbox->getplanningstatus(601,$this->employeedetails->getDeptCode($empcode)); //print_r($getAdminList);
          $nav_tools['hod']=$empcode;
          $i=1;$nav_tools['tr']=''; 
       foreach($getAdminList as $sub_list)
        {
            $getFields_qry=$this->ecm_db_model_inbox->getrequest($sub_list->requestno);
            foreach($getFields_qry as $list);
            
            /*
            $nav_tools['tr'].="<tr>
                <td>".$list->requestno."<br />
                    <a href='".base_url()."index.php/ecm/planningfaisap/".$list->requestno."/".$sub_list->hid."/'>View</a></td>        
                <td>".date('m',strtotime($list->date)).date('y',strtotime($list->date))." - ".$list->ecrno." - ".$this->ecm_db_model_inbox->getshortcutnameValue($list->descipline)."</td>
                <td>".$this->ecm_db_model_inbox->getSelectionValue($list->category)."</td>
                <td>".$this->ecm_db_model_inbox->getSelectionValue($list->descipline)."</td>
                <td>".$list->reason."</td>    
                <td>".$this->employeedetails->getName($list->createdby)."</td>
                <td>".date('d-m-Y',strtotime($list->date))."</td>       	
                </tr>";
            
            $i++;*/
            
            $prjectdisplay="";     
            $getitemList=$this->ecm_db_model->getitemlist($sub_list->requestno,'4'); //to get all records under HOD  from db
            foreach($getitemList as $itemList){
            $projectassigned=array();
            $bert=explode(',',$itemList->header);
            for($qe=0;$qe<count($bert);$qe++){
                array_push($projectassigned,$this->employeedetails->getName($bert[$qe]));
                }
                $prjectdisplay.="<b>".$this->ecm_db_model->getprojectnamenew($itemList->itemcategory)."</b>  -  ".$this->ecm_db_model->getprojectnamenew($itemList->revno)."<br/>";
            }
                
            $nav_tools['tr'].="<tr>
                <td>".date('m',strtotime($list->date)).date('y',strtotime($list->date))." - ".$list->ecrno." - ".$this->ecm_db_model_inbox->getshortcutnameValue($list->descipline)."
                    <br /><a href='".base_url()."index.php/ecm/planningfaisap/".$list->requestno."/".$sub_list->hid."/'>View</a></td>
                <td>".$this->ecm_db_model_inbox->getSelectionValue($list->descipline)."</td>
                <td>".@$prjectdisplay."</td>
                <td>".$this->ecm_db_model_inbox->getSelectionValue($list->category)."</td>
                <td>".$list->name_pcb."</td>    
                <td>".$list->reason."</td>    
                <td>".$this->employeedetails->getName($list->createdby)."</td>
                <td>".date('d-m-Y',strtotime($list->date))."</td>       	
                <td>".@join(',',@$projectassigned)."</td>       	
                </tr>";
            
            $i++;
            
        } 
        if($empcode !=''){
            $this->load->view('inbox/ecmlist',$nav_tools);//both alternate and alternate part view same
        }else{
            $this->load->view('error');
        }
    //}
     $this->load->view('footer');
    }
    function faiconfirmation(){
    
    $data['title']="ME List";
        //$empcode=$this->employeedetails->getEmpcodeFromMd5($this->uri->segment(3));
        $empcode=$this->session->userdata("user_id");
        //$emp_ncrpty=$this->employeedetails->getMd5FromEmp($empcode);
        $data['empcode']=$empcode;
        $data['employeedetails']=$this->employeedetails->getEmployeeName($empcode);
        $data['empDept']=  $this->employeedetails->getDept($empcode);
        $data['navigationmenu']=$this->navigationmenu->navigationTabs();
        $this->load->view('header',$data);

        $titleData['title']="";
        $this->load->view('title',$titleData);
        
          $getAdminList=$this->ecm_db_model_inbox->faidept($this->employeedetails->getDeptCode($empcode)); //print_r($getAdminList);
          $nav_tools['hod']=$empcode;
          $i=1;$nav_tools['tr']=''; 
       foreach($getAdminList as $sub_list)
        {
            $getFields_qry=$this->ecm_db_model_inbox->getrequest($sub_list->requestno);
            foreach($getFields_qry as $list);
            /*
            $nav_tools['tr'].="<tr>
                <td>".$list->requestno."<br />
                    <a href='".base_url()."index.php/ecm/ecmfaidept/".$list->requestno."'>View</a></td>        
                <td>".date('m',strtotime($list->date)).date('y',strtotime($list->date))." - ".$list->ecrno." - ".$this->ecm_db_model_inbox->getshortcutnameValue($list->descipline)."</td>
                <td>".$this->ecm_db_model_inbox->getSelectionValue($list->category)."</td>
                <td>".$this->ecm_db_model_inbox->getSelectionValue($list->descipline)."</td>
                <td>".$list->reason."</td>    
                <td>".$this->employeedetails->getName($list->createdby)."</td>
                <td>".date('d-m-Y',strtotime($list->date))."</td>       	
                </tr>";
            
            $i++;*/
            $prjectdisplay="";     
            $getitemList=$this->ecm_db_model->getitemlist($sub_list->requestno,'4'); //to get all records under HOD  from db
            foreach($getitemList as $itemList){
            $projectassigned=array();
            $bert=explode(',',$itemList->header);
            for($qe=0;$qe<count($bert);$qe++){
                array_push($projectassigned,$this->employeedetails->getName($bert[$qe]));
                }
                $prjectdisplay.="<b>".$this->ecm_db_model->getprojectnamenew($itemList->itemcategory)."</b>  -  ".$this->ecm_db_model->getprojectnamenew($itemList->revno)."<br/>";
            }
                
            $nav_tools['tr'].="<tr>
                <td>".date('m',strtotime($list->date)).date('y',strtotime($list->date))." - ".$list->ecrno." - ".$this->ecm_db_model_inbox->getshortcutnameValue($list->descipline)."
                    <br /><a href='".base_url()."index.php/ecm/ecmfaidept/".$list->requestno."'>View</a></td>
                <td>".$this->ecm_db_model_inbox->getSelectionValue($list->descipline)."</td>
                <td>".@$prjectdisplay."</td>
                <td>".$this->ecm_db_model_inbox->getSelectionValue($list->category)."</td>
                <td>".$list->name_pcb."</td>    
                <td>".$list->reason."</td>    
                <td>".$this->employeedetails->getName($list->createdby)."</td>
                <td>".date('d-m-Y',strtotime($list->date))."</td>       	
                <td>".@join(',',@$projectassigned)."</td>       	
                </tr>";
            
            $i++;
            
        } 
        if($empcode !=''){
            $this->load->view('inbox/ecmlist',$nav_tools);//both alternate and alternate part view same
        }else{
            $this->load->view('error');
        }
    //}
     $this->load->view('footer');
    }
    function faimeconfirmation(){
    
    $data['title']="ME List";
        //$empcode=$this->employeedetails->getEmpcodeFromMd5($this->uri->segment(3));
        $empcode=$this->session->userdata("user_id");
        //$emp_ncrpty=$this->employeedetails->getMd5FromEmp($empcode);
        $data['empcode']=$empcode;
        $data['employeedetails']=$this->employeedetails->getEmployeeName($empcode);
        $data['empDept']=  $this->employeedetails->getDept($empcode);
        $data['navigationmenu']=$this->navigationmenu->navigationTabs();
        $this->load->view('header',$data);

        $titleData['title']="";
        $this->load->view('title',$titleData);
        
          $getAdminList=$this->ecm_db_model_inbox->faimedept(); //print_r($getAdminList);
          $nav_tools['hod']=$empcode;
          $i=1;$nav_tools['tr']=''; 
       foreach($getAdminList as $sub_list)
        {
            $getFields_qry=$this->ecm_db_model_inbox->getrequest($sub_list->requestno);
            foreach($getFields_qry as $list);
            /*
            $nav_tools['tr'].="<tr>
                <td>".$list->requestno."<br />
                    <a href='".base_url()."index.php/ecm/faimeconfirmation/".$list->requestno."'>View</a></td>        
                <td>".date('m',strtotime($list->date)).date('y',strtotime($list->date))." - ".$list->ecrno." - ".$this->ecm_db_model_inbox->getshortcutnameValue($list->descipline)."</td>
                <td>".$this->ecm_db_model_inbox->getSelectionValue($list->category)."</td>
                <td>".$this->ecm_db_model_inbox->getSelectionValue($list->descipline)."</td>
                <td>".$list->reason."</td>    
                <td>".$this->employeedetails->getName($list->createdby)."</td>
                <td>".date('d-m-Y',strtotime($list->date))."</td>       	
                </tr>";
            
            $i++;*/
            $prjectdisplay="";     
            $getitemList=$this->ecm_db_model->getitemlist($sub_list->requestno,'4'); //to get all records under HOD  from db
            foreach($getitemList as $itemList){
            $projectassigned=array();
            $bert=explode(',',$itemList->header);
            for($qe=0;$qe<count($bert);$qe++){
                array_push($projectassigned,$this->employeedetails->getName($bert[$qe]));
                }
                $prjectdisplay.="<b>".$this->ecm_db_model->getprojectnamenew($itemList->itemcategory)."</b>  -  ".$this->ecm_db_model->getprojectnamenew($itemList->revno)."<br/>";
            }
                
            $nav_tools['tr'].="<tr>
                <td>".date('m',strtotime($list->date)).date('y',strtotime($list->date))." - ".$list->ecrno." - ".$this->ecm_db_model_inbox->getshortcutnameValue($list->descipline)."
                    <br /><a href='".base_url()."index.php/ecm/faimeconfirmation/".$list->requestno."'>View</a></td>
                <td>".$this->ecm_db_model_inbox->getSelectionValue($list->descipline)."</td>
                <td>".@$prjectdisplay."</td>
                <td>".$this->ecm_db_model_inbox->getSelectionValue($list->category)."</td>
                <td>".$list->name_pcb."</td>    
                <td>".$list->reason."</td>    
                <td>".$this->employeedetails->getName($list->createdby)."</td>
                <td>".date('d-m-Y',strtotime($list->date))."</td>       	
                <td>".@join(',',@$projectassigned)."</td>       	
                </tr>";
            
            $i++;
            
        } 
        if($empcode !=''){
            $this->load->view('inbox/ecmlist',$nav_tools);//both alternate and alternate part view same
        }else{
            $this->load->view('error');
        }
    //}
     $this->load->view('footer');
    }
    function faidesignerconfirmation(){
    
    $data['title']="ME List";
        //$empcode=$this->employeedetails->getEmpcodeFromMd5($this->uri->segment(3));
        $empcode=$this->session->userdata("user_id");
        //$emp_ncrpty=$this->employeedetails->getMd5FromEmp($empcode);
        $data['empcode']=$empcode;
        $data['employeedetails']=$this->employeedetails->getEmployeeName($empcode);
        $data['empDept']=  $this->employeedetails->getDept($empcode);
        $data['navigationmenu']=$this->navigationmenu->navigationTabs();
        $this->load->view('header',$data);

        $titleData['title']="";
        $this->load->view('title',$titleData);
        
          $getAdminList=$this->ecm_db_model_inbox->faidesignermedept($empcode); //print_r($getAdminList);
          $nav_tools['hod']=$empcode;
          $i=1;$nav_tools['tr']=''; 
       foreach($getAdminList as $sub_list)
        {
            $getFields_qry=$this->ecm_db_model_inbox->getrequest($sub_list->requestno);
            foreach($getFields_qry as $list);
            /*
            $nav_tools['tr'].="<tr>
                <td>".$list->requestno."<br />
                    <a href='".base_url()."index.php/ecm/faidesignermeconfirmation/".$list->requestno."'>View</a></td>        
                <td>".date('m',strtotime($list->date)).date('y',strtotime($list->date))." - ".$list->ecrno." - ".$this->ecm_db_model_inbox->getshortcutnameValue($list->descipline)."</td>
                <td>".$this->ecm_db_model_inbox->getSelectionValue($list->category)."</td>
                <td>".$this->ecm_db_model_inbox->getSelectionValue($list->descipline)."</td>
                <td>".$list->reason."</td>    
                <td>".$this->employeedetails->getName($list->createdby)."</td>
                <td>".date('d-m-Y',strtotime($list->date))."</td>       	
                </tr>";
            
            $i++;*/
            $prjectdisplay="";     
            $getitemList=$this->ecm_db_model->getitemlist($sub_list->requestno,'4'); //to get all records under HOD  from db
            foreach($getitemList as $itemList){
            $projectassigned=array();
            $bert=explode(',',$itemList->header);
            for($qe=0;$qe<count($bert);$qe++){
                array_push($projectassigned,$this->employeedetails->getName($bert[$qe]));
                }
                $prjectdisplay.="<b>".$this->ecm_db_model->getprojectnamenew($itemList->itemcategory)."</b>  -  ".$this->ecm_db_model->getprojectnamenew($itemList->revno)."<br/>";
            }
                
            $nav_tools['tr'].="<tr>
                <td>".date('m',strtotime($list->date)).date('y',strtotime($list->date))." - ".$list->ecrno." - ".$this->ecm_db_model_inbox->getshortcutnameValue($list->descipline)."
                    <br /><a href='".base_url()."index.php/ecm/faidesignermeconfirmation/".$list->requestno."'>View</a></td>
                <td>".$this->ecm_db_model_inbox->getSelectionValue($list->descipline)."</td>
                <td>".@$prjectdisplay."</td>
                <td>".$this->ecm_db_model_inbox->getSelectionValue($list->category)."</td>
                <td>".$list->name_pcb."</td>    
                <td>".$list->reason."</td>    
                <td>".$this->employeedetails->getName($list->createdby)."</td>
                <td>".date('d-m-Y',strtotime($list->date))."</td>       	
                <td>".@join(',',@$projectassigned)."</td>       	
                </tr>";
            
            $i++;
        } 
        if($empcode !=''){
            $this->load->view('inbox/ecmlist',$nav_tools);//both alternate and alternate part view same
        }else{
            $this->load->view('error');
        }
    //}
     $this->load->view('footer');
    }
    function faincconfirmation(){
    
    $data['title']="ME List";
        //$empcode=$this->employeedetails->getEmpcodeFromMd5($this->uri->segment(3));
        $empcode=$this->session->userdata("user_id");
        //$emp_ncrpty=$this->employeedetails->getMd5FromEmp($empcode);
        $data['empcode']=$empcode;
        $data['employeedetails']=$this->employeedetails->getEmployeeName($empcode);
        $data['empDept']=  $this->employeedetails->getDept($empcode);
        $data['navigationmenu']=$this->navigationmenu->navigationTabs();
        $this->load->view('header',$data);

        $titleData['title']="";
        $this->load->view('title',$titleData);
        
          $getAdminList=$this->ecm_db_model_inbox->faincconfirmation(); //print_r($getAdminList);
          $nav_tools['hod']=$empcode;
          $i=1;$nav_tools['tr']=''; 
       foreach($getAdminList as $sub_list)
        {
            $getFields_qry=$this->ecm_db_model_inbox->getrequest($sub_list->requestno);
            foreach($getFields_qry as $list);
            /*
            $nav_tools['tr'].="<tr>
                <td>".$list->requestno."<br />
                    <a href='".base_url()."index.php/ecm/faincmeconfirmation/".$list->requestno."'>View</a></td>        
                <td>".date('m',strtotime($list->date)).date('y',strtotime($list->date))." - ".$list->ecrno." - ".$this->ecm_db_model_inbox->getshortcutnameValue($list->descipline)."</td>
                <td>".$this->ecm_db_model_inbox->getSelectionValue($list->category)."</td>
                <td>".$this->ecm_db_model_inbox->getSelectionValue($list->descipline)."</td>
                <td>".$list->reason."</td>    
                <td>".$this->employeedetails->getName($list->createdby)."</td>
                <td>".date('d-m-Y',strtotime($list->date))."</td>       	
                </tr>";
            
            $i++;*/
            
            $prjectdisplay="";     
            $getitemList=$this->ecm_db_model->getitemlist($sub_list->requestno,'4'); //to get all records under HOD  from db
            foreach($getitemList as $itemList){
            $projectassigned=array();
            $bert=explode(',',$itemList->header);
            for($qe=0;$qe<count($bert);$qe++){
                array_push($projectassigned,$this->employeedetails->getName($bert[$qe]));
                }
                $prjectdisplay.="<b>".$this->ecm_db_model->getprojectnamenew($itemList->itemcategory)."</b>  -  ".$this->ecm_db_model->getprojectnamenew($itemList->revno)."<br/>";
            }
                
            $nav_tools['tr'].="<tr>
                <td>".date('m',strtotime($list->date)).date('y',strtotime($list->date))." - ".$list->ecrno." - ".$this->ecm_db_model_inbox->getshortcutnameValue($list->descipline)."
                    <br /><a href='".base_url()."index.php/ecm/faincmeconfirmation/".$list->requestno."'>View</a></td>
                <td>".$this->ecm_db_model_inbox->getSelectionValue($list->descipline)."</td>
                <td>".@$prjectdisplay."</td>
                <td>".$this->ecm_db_model_inbox->getSelectionValue($list->category)."</td>
                <td>".$list->name_pcb."</td>    
                <td>".$list->reason."</td>    
                <td>".$this->employeedetails->getName($list->createdby)."</td>
                <td>".date('d-m-Y',strtotime($list->date))."</td>       	
                <td>".@join(',',@$projectassigned)."</td>       	
                </tr>";
            
            $i++;
        } 
        if($empcode !=''){
            $this->load->view('inbox/ecmlist',$nav_tools);//both alternate and alternate part view same
        }else{
            $this->load->view('error');
        }
    //}
     $this->load->view('footer');
    }
    function planningconfirmation(){
    
    $data['title']="ME List";
        //$empcode=$this->employeedetails->getEmpcodeFromMd5($this->uri->segment(3));
        $empcode=$this->session->userdata("user_id");
        //$emp_ncrpty=$this->employeedetails->getMd5FromEmp($empcode);
        $data['empcode']=$empcode;
        $data['employeedetails']=$this->employeedetails->getEmployeeName($empcode);
        $data['empDept']=  $this->employeedetails->getDept($empcode);
        $data['navigationmenu']=$this->navigationmenu->navigationTabs();
        $this->load->view('header',$data);

        $titleData['title']="";
        $this->load->view('title',$titleData);
        
          $getAdminList=$this->ecm_db_model_inbox->planningconfirmation(); //print_r($getAdminList);
          $nav_tools['hod']=$empcode;
          $i=1;$nav_tools['tr']=''; 
       foreach($getAdminList as $sub_list)
        {
            $getFields_qry=$this->ecm_db_model_inbox->getrequest($sub_list->requestno);
            foreach($getFields_qry as $list);
            /*
            $nav_tools['tr'].="<tr>
                <td>".$list->requestno."<br />
                    <a href='".base_url()."index.php/ecm/planningmeconfirmation/".$list->requestno."/".$sub_list->hid."/".$sub_list->repeatid."'>View</a></td>        
                <td>".date('m',strtotime($list->date)).date('y',strtotime($list->date))." - ".$list->ecrno." - ".$this->ecm_db_model_inbox->getshortcutnameValue($list->descipline)."</td>
                <td>".$this->ecm_db_model_inbox->getSelectionValue($list->category)."</td>
                <td>".$this->ecm_db_model_inbox->getSelectionValue($list->descipline)."</td>
                <td>".$list->reason."</td>    
                <td>".$this->employeedetails->getName($list->createdby)."</td>
                <td>".date('d-m-Y',strtotime($list->date))."</td>       	
                </tr>";
            
            $i++;*/
            $prjectdisplay="";     
            $getitemList=$this->ecm_db_model->getitemlist($sub_list->requestno,'4'); //to get all records under HOD  from db
            foreach($getitemList as $itemList){
            $projectassigned=array();
            $bert=explode(',',$itemList->header);
            for($qe=0;$qe<count($bert);$qe++){
                array_push($projectassigned,$this->employeedetails->getName($bert[$qe]));
                }
                $prjectdisplay.="<b>".$this->ecm_db_model->getprojectnamenew($itemList->itemcategory)."</b>  -  ".$this->ecm_db_model->getprojectnamenew($itemList->revno)."<br/>";
            }
            $getemList=$this->ecm_db_model->getplanningcolor(1304,$list->requestno,710,$sub_list->repeatid);
            foreach($getemList as $getemListli);
            if(@$getemListli->lineitemno=='717'){ $cl='style="background:#ccffcc;"'; }
            elseif(@$getemListli->lineitemno=='716'){ $cl='style="background:#ffccff;"'; }
            if(empty($getemList)){
               $cl=""; 
            }
            $nav_tools['tr'].="<tr>
                <td ".@$cl.">".date('m',strtotime($list->date)).date('y',strtotime($list->date))." - ".$list->ecrno." - ".$this->ecm_db_model_inbox->getshortcutnameValue($list->descipline)."
                    <br /><a href='".base_url()."index.php/ecm/planningmeconfirmation/".$list->requestno."/".$sub_list->hid."/".$sub_list->repeatid."'>View</a></td>
                <td>".$this->ecm_db_model_inbox->getSelectionValue($list->descipline)."</td>
                <td>".@$prjectdisplay."</td>
                <td>".$this->ecm_db_model_inbox->getSelectionValue($list->category)."</td>
                <td>".$list->name_pcb."</td>    
                <td>".$list->reason."</td>    
                <td>".$this->employeedetails->getName($list->createdby)."</td>
                <td>".date('d-m-Y H:i:s',strtotime($sub_list->date))."</td>       	
                <td>".@join(',',@$projectassigned)."</td>
                <td>".@$sub_list->repeatid."</td>
                </tr>";
            
            $i++;
        } 
        if($empcode !=''){
            $this->load->view('inbox/ecmlistplanning',$nav_tools);//both alternate and alternate part view same
        }else{
            $this->load->view('error');
        }
    //}
     $this->load->view('footer');
    }
    function materailconfirmation(){
    
    $data['title']="ME List";
        //$empcode=$this->employeedetails->getEmpcodeFromMd5($this->uri->segment(3));
        $empcode=$this->session->userdata("user_id");
        //$emp_ncrpty=$this->employeedetails->getMd5FromEmp($empcode);
        $data['empcode']=$empcode;
        $data['employeedetails']=$this->employeedetails->getEmployeeName($empcode);
        $data['empDept']=  $this->employeedetails->getDept($empcode);
        $data['navigationmenu']=$this->navigationmenu->navigationTabs();
        $this->load->view('header',$data);

        $titleData['title']="";
        $this->load->view('title',$titleData);
        
          $getAdminList=$this->ecm_db_model_inbox->materailconfirmation(); //print_r($getAdminList);
          $nav_tools['hod']=$empcode;
          $i=1;$nav_tools['tr']=''; 
       foreach($getAdminList as $sub_list)
        {
            $getFields_qry=$this->ecm_db_model_inbox->getrequest($sub_list->requestno);
            foreach($getFields_qry as $list);
            /*
            $nav_tools['tr'].="<tr>
                <td>".$list->requestno."<br />
                    <a href='".base_url()."index.php/ecm/materailmeconfirmation/".$list->requestno."/".$sub_list->hid."/".$sub_list->repeatid."'>View</a></td>        
                <td>".date('m',strtotime($list->date)).date('y',strtotime($list->date))." - ".$list->ecrno." - ".$this->ecm_db_model_inbox->getshortcutnameValue($list->descipline)."</td>
                <td>".$this->ecm_db_model_inbox->getSelectionValue($list->category)."</td>
                <td>".$this->ecm_db_model_inbox->getSelectionValue($list->descipline)."</td>
                <td>".$list->reason."</td>    
                <td>".$this->employeedetails->getName($list->createdby)."</td>
                <td>".date('d-m-Y',strtotime($list->date))."</td>       	
                </tr>";
            
            $i++;*/
            $prjectdisplay="";     
            $getitemList=$this->ecm_db_model->getitemlist($sub_list->requestno,'4'); //to get all records under HOD  from db
            foreach($getitemList as $itemList){
            $projectassigned=array();
            $bert=explode(',',$itemList->header);
            for($qe=0;$qe<count($bert);$qe++){
                array_push($projectassigned,$this->employeedetails->getName($bert[$qe]));
                }
                $prjectdisplay.="<b>".$this->ecm_db_model->getprojectnamenew($itemList->itemcategory)."</b>  -  ".$this->ecm_db_model->getprojectnamenew($itemList->revno)."<br/>";
            }
                
            $nav_tools['tr'].="<tr>
                <td>".date('m',strtotime($list->date)).date('y',strtotime($list->date))." - ".$list->ecrno." - ".$this->ecm_db_model_inbox->getshortcutnameValue($list->descipline)."
                    <br /><a href='".base_url()."index.php/ecm/materailmeconfirmation/".$list->requestno."/".$sub_list->hid."/".$sub_list->repeatid."'>View</a></td>
                <td>".$this->ecm_db_model_inbox->getSelectionValue($list->descipline)."</td>
                <td>".@$prjectdisplay."</td>
                <td>".$this->ecm_db_model_inbox->getSelectionValue($list->category)."</td>
                <td>".$list->name_pcb."</td>    
                <td>".$list->reason."</td>    
                <td>".$this->employeedetails->getName($list->createdby)."</td>
                <td>".date('d-m-Y',strtotime($list->date))."</td>       	
                <td>".@join(',',@$projectassigned)."</td>
                <td>".@$sub_list->repeatid."</td>       	
                </tr>";
            
            $i++;
        } 
        if($empcode !=''){
            $this->load->view('inbox/ecmlistplanning',$nav_tools);//both alternate and alternate part view same
        }else{
            $this->load->view('error');
        }
    //}
     $this->load->view('footer');
    }
    function enduserconfirmation(){
    
    $data['title']="ME List";
        //$empcode=$this->employeedetails->getEmpcodeFromMd5($this->uri->segment(3));
        $empcode=$this->session->userdata("user_id");
        //$emp_ncrpty=$this->employeedetails->getMd5FromEmp($empcode);
        $data['empcode']=$empcode;
        $data['employeedetails']=$this->employeedetails->getEmployeeName($empcode);
        $data['empDept']=  $this->employeedetails->getDept($empcode);
        $data['navigationmenu']=$this->navigationmenu->navigationTabs();
        $this->load->view('header',$data);

        $titleData['title']="";
        $this->load->view('title',$titleData);
        
          $getAdminList=$this->ecm_db_model_inbox->ecmenduserlist(726); //print_r($getAdminList);
          $nav_tools['hod']=$empcode;
          $i=1;$nav_tools['tr']=''; 
       foreach($getAdminList as $sub_list)
        {
            $getFields_qry=$this->ecm_db_model_inbox->getrequest($sub_list->requestno);
            foreach($getFields_qry as $list);
            /*
            $nav_tools['tr'].="<tr>
                <td>".$list->requestno."<br />
                    <a href='".base_url()."index.php/ecm/ecmenduser/".$list->requestno."/".$sub_list->repeatid."'>View</a></td>        
                <td>".date('m',strtotime($list->date)).date('y',strtotime($list->date))." - ".$list->ecrno." - ".$this->ecm_db_model_inbox->getshortcutnameValue($list->descipline)."</td>
                <td>".$this->ecm_db_model_inbox->getSelectionValue($list->category)."</td>
                <td>".$this->ecm_db_model_inbox->getSelectionValue($list->descipline)."</td>
                <td>".$list->reason."</td>    
                <td>".$this->employeedetails->getName($list->createdby)."</td>
                <td>".date('d-m-Y',strtotime($list->date))."</td>       	
                </tr>";
            
            $i++;*/
            $prjectdisplay="";     
            $getitemList=$this->ecm_db_model->getitemlist($sub_list->requestno,'4'); //to get all records under HOD  from db
            foreach($getitemList as $itemList){
            $projectassigned=array();
            $bert=explode(',',$itemList->header);
            for($qe=0;$qe<count($bert);$qe++){
                array_push($projectassigned,$this->employeedetails->getName($bert[$qe]));
                }
                $prjectdisplay.="<b>".$this->ecm_db_model->getprojectnamenew($itemList->itemcategory)."</b>  -  ".$this->ecm_db_model->getprojectnamenew($itemList->revno)."<br/>";
            }
                
            $nav_tools['tr'].="<tr>
                <td>".date('m',strtotime($list->date)).date('y',strtotime($list->date))." - ".$list->ecrno." - ".$this->ecm_db_model_inbox->getshortcutnameValue($list->descipline)."
                    <br /><a href='".base_url()."index.php/ecm/ecmenduser/".$list->requestno."/".$sub_list->repeatid."'>View</a></td>
                <td>".$this->ecm_db_model_inbox->getSelectionValue($list->descipline)."</td>
                <td>".@$prjectdisplay."</td>
                <td>".$this->ecm_db_model_inbox->getSelectionValue($list->category)."</td>
                <td>".$list->name_pcb."</td>    
                <td>".$list->reason."</td>    
                <td>".$this->employeedetails->getName($list->createdby)."</td>
                <td>".date('d-m-Y',strtotime($list->date))."</td>       	
                <td>".@join(',',@$projectassigned)."</td>       	
                </tr>";
            
            $i++;
            
        } 
        if($empcode !=''){
            $this->load->view('inbox/ecmlist',$nav_tools);//both alternate and alternate part view same
        }else{
            $this->load->view('error');
        }
    //}
     $this->load->view('footer');
    }
    function inviewofimplementation(){
    
    $data['title']="ME List";
        //$empcode=$this->employeedetails->getEmpcodeFromMd5($this->uri->segment(3));
        $empcode=$this->session->userdata("user_id");
        //$emp_ncrpty=$this->employeedetails->getMd5FromEmp($empcode);
        $data['empcode']=$empcode;
        $data['employeedetails']=$this->employeedetails->getEmployeeName($empcode);
        $data['empDept']=  $this->employeedetails->getDept($empcode);
        $data['navigationmenu']=$this->navigationmenu->navigationTabs();
        $this->load->view('header',$data);

        $titleData['title']="";
        $this->load->view('title',$titleData);
        
          $getAdminList=$this->ecm_db_model_inbox->ecmivoilist('732,736'); //print_r($getAdminList);
          $nav_tools['hod']=$empcode;
          $i=1;$nav_tools['tr']=''; 
       foreach($getAdminList as $sub_list)
        {
            $getFields_qry=$this->ecm_db_model_inbox->getrequest($sub_list->requestno);
            foreach($getFields_qry as $list);
            /*
            $nav_tools['tr'].="<tr>
                <td>".$list->requestno."<br />
                    <a href='".base_url()."index.php/ecm/ecminov/".$list->requestno."/".$sub_list->repeatid."'>View</a></td>        
                <td>".date('m',strtotime($list->date)).date('y',strtotime($list->date))." - ".$list->ecrno." - ".$this->ecm_db_model_inbox->getshortcutnameValue($list->descipline)."</td>
                <td>".$this->ecm_db_model_inbox->getSelectionValue($list->category)."</td>
                <td>".$this->ecm_db_model_inbox->getSelectionValue($list->descipline)."</td>
                <td>".$list->reason."</td>    
                <td>".$this->employeedetails->getName($list->createdby)."</td>
                <td>".date('d-m-Y',strtotime($list->date))."</td>       	
                </tr>";
            
            $i++;*/
            $prjectdisplay="";     
            $getitemList=$this->ecm_db_model->getitemlist($sub_list->requestno,'4'); //to get all records under HOD  from db
            foreach($getitemList as $itemList){
            $projectassigned=array();
            $bert=explode(',',$itemList->header);
            for($qe=0;$qe<count($bert);$qe++){
                array_push($projectassigned,$this->employeedetails->getName($bert[$qe]));
                }
                $prjectdisplay.="<b>".$this->ecm_db_model->getprojectnamenew($itemList->itemcategory)."</b>  -  ".$this->ecm_db_model->getprojectnamenew($itemList->revno)."<br/>";
            }
                
            $nav_tools['tr'].="<tr>
                <td>".date('m',strtotime($list->date)).date('y',strtotime($list->date))." - ".$list->ecrno." - ".$this->ecm_db_model_inbox->getshortcutnameValue($list->descipline)."
                    <br /><a href='".base_url()."index.php/ecm/ecminov/".$list->requestno."/".$sub_list->repeatid."'>View</a></td>
                <td>".$this->ecm_db_model_inbox->getSelectionValue($list->descipline)."</td>
                <td>".@$prjectdisplay."</td>
                <td>".$this->ecm_db_model_inbox->getSelectionValue($list->category)."</td>
                <td>".$list->name_pcb."</td>    
                <td>".$list->reason."</td>    
                <td>".$this->employeedetails->getName($list->createdby)."</td>
                <td>".date('d-m-Y',strtotime($list->date))."</td>       	
                <td>".@join(',',@$projectassigned)."</td>       	
                </tr>";
            
            $i++;
        } 
        if($empcode !=''){
            $this->load->view('inbox/ecmlist',$nav_tools);//both alternate and alternate part view same
        }else{
            $this->load->view('error');
        }
    //}
     $this->load->view('footer');
    }
    function ecmestimationlist(){
    
    $data['title']="ME List";
        //$empcode=$this->employeedetails->getEmpcodeFromMd5($this->uri->segment(3));
        $empcode=$this->session->userdata("user_id");
        //$emp_ncrpty=$this->employeedetails->getMd5FromEmp($empcode);
        $data['empcode']=$empcode;
        $data['employeedetails']=$this->employeedetails->getEmployeeName($empcode);
        $data['empDept']=  $this->employeedetails->getDept($empcode);
        $data['navigationmenu']=$this->navigationmenu->navigationTabs();
        $this->load->view('header',$data);

        $titleData['title']="";
        $this->load->view('title',$titleData);
        
          $getAdminList=$this->ecm_db_model_inbox->getestimationstatus($empcode); //print_r($getAdminList);
          $nav_tools['hod']=$empcode;
          $i=1;$nav_tools['tr']=''; 
       foreach($getAdminList as $sub_list)
        {
            $getFields_qry=$this->ecm_db_model_inbox->getrequest($sub_list->requestno);
            foreach($getFields_qry as $list);
            /*
            $nav_tools['tr'].="<tr>
                <td>".$list->requestno."<br />
                    <a href='".base_url()."index.php/ecm/ecmestimation/".$list->requestno."/".$sub_list->hid."/".$sub_list->repeatid."'>View</a></td>        
                <td>".date('m',strtotime($list->date)).date('y',strtotime($list->date))." - ".$list->ecrno." - ".$this->ecm_db_model_inbox->getshortcutnameValue($list->descipline)."</td>
                <td>".$this->ecm_db_model_inbox->getSelectionValue($list->category)."</td>
                <td>".$this->ecm_db_model_inbox->getSelectionValue($list->descipline)."</td>
                <td>".$list->reason."</td>    
                <td>".$this->employeedetails->getName($list->createdby)."</td>
                <td>".date('d-m-Y',strtotime($list->date))."</td>       	
                </tr>";
            
            $i++;*/
            $prjectdisplay="";     
            $getitemList=$this->ecm_db_model->getitemlist($sub_list->requestno,'4'); //to get all records under HOD  from db
            foreach($getitemList as $itemList){
            $projectassigned=array();
            $bert=explode(',',$itemList->header);
            for($qe=0;$qe<count($bert);$qe++){
                array_push($projectassigned,$this->employeedetails->getName($bert[$qe]));
                }
                $prjectdisplay.="<b>".$this->ecm_db_model->getprojectnamenew($itemList->itemcategory)."</b>  -  ".$this->ecm_db_model->getprojectnamenew($itemList->revno)."<br/>";
            }
                
            $nav_tools['tr'].="<tr>
                <td>".date('m',strtotime($list->date)).date('y',strtotime($list->date))." - ".$list->ecrno." - ".$this->ecm_db_model_inbox->getshortcutnameValue($list->descipline)."
                    <br /><a href='".base_url()."index.php/ecm/ecmestimation/".$list->requestno."/".$sub_list->hid."/".$sub_list->repeatid."'>View</a></td>
                <td>".$this->ecm_db_model_inbox->getSelectionValue($list->descipline)."</td>
                <td>".@$prjectdisplay."</td>
                <td>".$this->ecm_db_model_inbox->getSelectionValue($list->category)."</td>
                <td>".$list->name_pcb."</td>    
                <td>".$list->reason."</td>    
                <td>".$this->employeedetails->getName($list->createdby)."</td>
                <td>".date('d-m-Y',strtotime($list->date))."</td>       	
                <td>".@join(',',@$projectassigned)."</td>       	
                </tr>";
            
            $i++;
        } 
        if($empcode !=''){
            $this->load->view('inbox/ecmlist',$nav_tools);//both alternate and alternate part view same
        }else{
            $this->load->view('error');
        }
    //}
     $this->load->view('footer');
    }
    function ecmplanstatus(){
    
    $data['title']="ME List";
        //$empcode=$this->employeedetails->getEmpcodeFromMd5($this->uri->segment(3));
        $empcode=$this->session->userdata("user_id");
        //$emp_ncrpty=$this->employeedetails->getMd5FromEmp($empcode);
        $data['empcode']=$empcode;
        $data['employeedetails']=$this->employeedetails->getEmployeeName($empcode);
        $data['empDept']=  $this->employeedetails->getDept($empcode);
        $data['navigationmenu']=$this->navigationmenu->navigationTabs();
        $this->load->view('header',$data);

        $titleData['title']="";
        $this->load->view('title',$titleData);
        
          $getAdminList=$this->ecm_db_model_inbox->ecmplanverification(); //print_r($getAdminList);
          $nav_tools['hod']=$empcode;
          $i=1;$nav_tools['tr']=''; 
       foreach($getAdminList as $sub_list)
        {
            $getFields_qry=$this->ecm_db_model_inbox->getrequest($sub_list->requestno);
            foreach($getFields_qry as $list);
            
            /*
            $nav_tools['tr'].="<tr>
                <td>".$list->requestno."<br />
                    <a href='".base_url()."index.php/ecm/ecmplanstatusview/".$list->requestno."/".$sub_list->hid."/".$sub_list->repeatid."'>View</a></td>        
                <td>".date('m',strtotime($list->date)).date('y',strtotime($list->date))." - ".$list->ecrno." - ".$this->ecm_db_model_inbox->getshortcutnameValue($list->descipline)."</td>
                <td>".$this->ecm_db_model_inbox->getSelectionValue($list->category)."</td>
                <td>".$this->ecm_db_model_inbox->getSelectionValue($list->descipline)."</td>
                <td>".$list->reason."</td>    
                <td>".$this->employeedetails->getName($list->createdby)."</td>
                <td>".date('d-m-Y',strtotime($list->date))."</td>       	
                </tr>";
            
            $i++;*/
            $prjectdisplay="";     
            $getitemList=$this->ecm_db_model->getitemlist($sub_list->requestno,'4'); //to get all records under HOD  from db
            foreach($getitemList as $itemList){
            $projectassigned=array();
            $bert=explode(',',$itemList->header);
            for($qe=0;$qe<count($bert);$qe++){
                array_push($projectassigned,$this->employeedetails->getName($bert[$qe]));
                }
                $prjectdisplay.="<b>".$this->ecm_db_model->getprojectnamenew($itemList->itemcategory)."</b>  -  ".$this->ecm_db_model->getprojectnamenew($itemList->revno)."<br/>";
            }
                
            $nav_tools['tr'].="<tr>
                <td>".date('m',strtotime($list->date)).date('y',strtotime($list->date))." - ".$list->ecrno." - ".$this->ecm_db_model_inbox->getshortcutnameValue($list->descipline)."
                    <br /><a href='".base_url()."index.php/ecm/ecmplanstatusview/".$list->requestno."/".$sub_list->hid."/".$sub_list->repeatid."'>View</a></td>
                <td>".$this->ecm_db_model_inbox->getSelectionValue($list->descipline)."</td>
                <td>".@$prjectdisplay."</td>
                <td>".$this->ecm_db_model_inbox->getSelectionValue($list->category)."</td>
                <td>".$list->name_pcb."</td>    
                <td>".$list->reason."</td>    
                <td>".$this->employeedetails->getName($list->createdby)."</td>
                <td>".date('d-m-Y',strtotime($list->date))."</td>       	
                <td>".@join(',',@$projectassigned)."</td>       	
                </tr>";
            
            $i++;
        } 
        if($empcode !=''){
            $this->load->view('inbox/ecmlist',$nav_tools);//both alternate and alternate part view same
        }else{
            $this->load->view('error');
        }
    //}
     $this->load->view('footer');
    }
    function ecmiar(){
    
    $data['title']="ME List";
        //$empcode=$this->employeedetails->getEmpcodeFromMd5($this->uri->segment(3));
        $empcode=$this->session->userdata("user_id");
        //$emp_ncrpty=$this->employeedetails->getMd5FromEmp($empcode);
        $data['empcode']=$empcode;
        $data['employeedetails']=$this->employeedetails->getEmployeeName($empcode);
        $data['empDept']=  $this->employeedetails->getDept($empcode);
        $data['navigationmenu']=$this->navigationmenu->navigationTabs();
        $this->load->view('header',$data);

        $titleData['title']="";
        $this->load->view('title',$titleData);
        
          $getAdminList=$this->ecm_db_model_inbox->ecmiar(); //print_r($getAdminList);
          $nav_tools['hod']=$empcode;
          $i=1;$nav_tools['tr']=''; 
       foreach($getAdminList as $sub_list)
        {
            $getFields_qry=$this->ecm_db_model_inbox->getrequest($sub_list->requestno);
            foreach($getFields_qry as $list);
            /*
            $nav_tools['tr'].="<tr>
                <td>".$list->requestno."<br />
                    <a href='".base_url()."index.php/ecm/ecmiarview/".$list->requestno."/".$sub_list->hid."/".$sub_list->repeatid."'>View</a></td>        
                <td>".date('m',strtotime($list->date)).date('y',strtotime($list->date))." - ".$list->ecrno." - ".$this->ecm_db_model_inbox->getshortcutnameValue($list->descipline)."</td>
                <td>".$this->ecm_db_model_inbox->getSelectionValue($list->category)."</td>
                <td>".$this->ecm_db_model_inbox->getSelectionValue($list->descipline)."</td>
                <td>".$list->reason."</td>    
                <td>".$this->employeedetails->getName($list->createdby)."</td>
                <td>".date('d-m-Y',strtotime($list->date))."</td>       	
                </tr>";
            
            $i++;*/
            
            $prjectdisplay="";     
            $getitemList=$this->ecm_db_model->getitemlist($sub_list->requestno,'4'); //to get all records under HOD  from db
            foreach($getitemList as $itemList){
            $projectassigned=array();
            $bert=explode(',',$itemList->header);
            for($qe=0;$qe<count($bert);$qe++){
                array_push($projectassigned,$this->employeedetails->getName($bert[$qe]));
                }
                $prjectdisplay.="<b>".$this->ecm_db_model->getprojectnamenew($itemList->itemcategory)."</b>  -  ".$this->ecm_db_model->getprojectnamenew($itemList->revno)."<br/>";
            }
                
            $nav_tools['tr'].="<tr>
                <td>".date('m',strtotime($list->date)).date('y',strtotime($list->date))." - ".$list->ecrno." - ".$this->ecm_db_model_inbox->getshortcutnameValue($list->descipline)."
                    <br /><a href='".base_url()."index.php/ecm/ecmiarview/".$list->requestno."/".$sub_list->hid."/".$sub_list->repeatid."'>View</a></td>
                <td>".$this->ecm_db_model_inbox->getSelectionValue($list->descipline)."</td>
                <td>".@$prjectdisplay."</td>
                <td>".$this->ecm_db_model_inbox->getSelectionValue($list->category)."</td>
                <td>".$list->name_pcb."</td>    
                <td>".$list->reason."</td>    
                <td>".$this->employeedetails->getName($list->createdby)."</td>
                <td>".date('d-m-Y',strtotime($list->date))."</td>       	
                <td>".@join(',',@$projectassigned)."</td>       	
                </tr>";
            
            $i++;
        } 
        if($empcode !=''){
            $this->load->view('inbox/ecmlist',$nav_tools);//both alternate and alternate part view same
        }else{
            $this->load->view('error');
        }
    //}
     $this->load->view('footer');
    }
    function ecmiar1(){
    
    $data['title']="ME List";
        //$empcode=$this->employeedetails->getEmpcodeFromMd5($this->uri->segment(3));
        $empcode=$this->session->userdata("user_id");
        //$emp_ncrpty=$this->employeedetails->getMd5FromEmp($empcode);
        $data['empcode']=$empcode;
        $data['employeedetails']=$this->employeedetails->getEmployeeName($empcode);
        $data['empDept']=  $this->employeedetails->getDept($empcode);
        $data['navigationmenu']=$this->navigationmenu->navigationTabs();
        $this->load->view('header',$data);

        $titleData['title']="";
        $this->load->view('title',$titleData);
        
          $getAdminList=$this->ecm_db_model_inbox->ecmiar1(); //print_r($getAdminList);
          $nav_tools['hod']=$empcode;
          $i=1;$nav_tools['tr']=''; 
       foreach($getAdminList as $sub_list)
        {
            $getFields_qry=$this->ecm_db_model_inbox->getrequest($sub_list->requestno);
            foreach($getFields_qry as $list);
            /*
            $nav_tools['tr'].="<tr>
                <td>".$list->requestno."<br />
                    <a href='".base_url()."index.php/ecm/ecmiarview1/".$list->requestno."/".$sub_list->hid."/".$sub_list->repeatid."'>View</a></td>        
                <td>".date('m',strtotime($list->date)).date('y',strtotime($list->date))." - ".$list->ecrno." - ".$this->ecm_db_model_inbox->getshortcutnameValue($list->descipline)."</td>
                <td>".$this->ecm_db_model_inbox->getSelectionValue($list->category)."</td>
                <td>".$this->ecm_db_model_inbox->getSelectionValue($list->descipline)."</td>
                <td>".$list->reason."</td>    
                <td>".$this->employeedetails->getName($list->createdby)."</td>
                <td>".date('d-m-Y',strtotime($list->date))."</td>       	
                </tr>";
            
            $i++;*/
            $prjectdisplay="";     
            $getitemList=$this->ecm_db_model->getitemlist($sub_list->requestno,'4'); //to get all records under HOD  from db
            foreach($getitemList as $itemList){
            $projectassigned=array();
            $bert=explode(',',$itemList->header);
            for($qe=0;$qe<count($bert);$qe++){
                array_push($projectassigned,$this->employeedetails->getName($bert[$qe]));
                }
                $prjectdisplay.="<b>".$this->ecm_db_model->getprojectnamenew($itemList->itemcategory)."</b>  -  ".$this->ecm_db_model->getprojectnamenew($itemList->revno)."<br/>";
            }
                
            $nav_tools['tr'].="<tr>
                <td>".date('m',strtotime($list->date)).date('y',strtotime($list->date))." - ".$list->ecrno." - ".$this->ecm_db_model_inbox->getshortcutnameValue($list->descipline)."
                    <br /><a href='".base_url()."index.php/ecm/ecmiarview1/".$list->requestno."/".$sub_list->hid."/".$sub_list->repeatid."'>View</a></td>
                <td>".$this->ecm_db_model_inbox->getSelectionValue($list->descipline)."</td>
                <td>".@$prjectdisplay."</td>
                <td>".$this->ecm_db_model_inbox->getSelectionValue($list->category)."</td>
                <td>".$list->name_pcb."</td>    
                <td>".$list->reason."</td>    
                <td>".$this->employeedetails->getName($list->createdby)."</td>
                <td>".date('d-m-Y',strtotime($list->date))."</td>       	
                <td>".@join(',',@$projectassigned)."</td>       	
                </tr>";
            
            $i++;
        } 
        if($empcode !=''){
            $this->load->view('inbox/ecmlist',$nav_tools);//both alternate and alternate part view same
        }else{
            $this->load->view('error');
        }
    //}
     $this->load->view('footer');
    }
   function ecmiar2(){
    
    $data['title']="ME List";
        //$empcode=$this->employeedetails->getEmpcodeFromMd5($this->uri->segment(3));
        $empcode=$this->session->userdata("user_id");
        //$emp_ncrpty=$this->employeedetails->getMd5FromEmp($empcode);
        $data['empcode']=$empcode;
        $data['employeedetails']=$this->employeedetails->getEmployeeName($empcode);
        $data['empDept']=  $this->employeedetails->getDept($empcode);
        $data['navigationmenu']=$this->navigationmenu->navigationTabs();
        $this->load->view('header',$data);

        $titleData['title']="";
        $this->load->view('title',$titleData);
        
          $getAdminList=$this->ecm_db_model_inbox->ecmiar2(); //print_r($getAdminList);
          $nav_tools['hod']=$empcode;
          $i=1;$nav_tools['tr']=''; 
       foreach($getAdminList as $sub_list)
        {
            $getFields_qry=$this->ecm_db_model_inbox->getrequest($sub_list->requestno);
            foreach($getFields_qry as $list);
            /*
            $nav_tools['tr'].="<tr>
                <td>".$list->requestno."<br />
                    <a href='".base_url()."index.php/ecm/ecmiarview1/".$list->requestno."/".$sub_list->hid."/".$sub_list->repeatid."/view'>View</a></td>        
                <td>".date('m',strtotime($list->date)).date('y',strtotime($list->date))." - ".$list->ecrno." - ".$this->ecm_db_model_inbox->getshortcutnameValue($list->descipline)."</td>
                <td>".$this->ecm_db_model_inbox->getSelectionValue($list->category)."</td>
                <td>".$this->ecm_db_model_inbox->getSelectionValue($list->descipline)."</td>
                <td>".$list->reason."</td>    
                <td>".$this->employeedetails->getName($list->createdby)."</td>
                <td>".date('d-m-Y',strtotime($list->date))."</td>       	
                </tr>";
            
            $i++;*/
            
            $prjectdisplay="";     
            $getitemList=$this->ecm_db_model->getitemlist($sub_list->requestno,'4'); //to get all records under HOD  from db
            foreach($getitemList as $itemList){
            $projectassigned=array();
            $bert=explode(',',$itemList->header);
            for($qe=0;$qe<count($bert);$qe++){
                array_push($projectassigned,$this->employeedetails->getName($bert[$qe]));
                }
                $prjectdisplay.="<b>".$this->ecm_db_model->getprojectnamenew($itemList->itemcategory)."</b>  -  ".$this->ecm_db_model->getprojectnamenew($itemList->revno)."<br/>";
            }
                
            $nav_tools['tr'].="<tr>
                <td>".date('m',strtotime($list->date)).date('y',strtotime($list->date))." - ".$list->ecrno." - ".$this->ecm_db_model_inbox->getshortcutnameValue($list->descipline)."
                    <br /><a href='".base_url()."index.php/ecm/ecmiarview1/".$list->requestno."/".$sub_list->hid."/".$sub_list->repeatid."/view'>View</a></td>
                <td>".$this->ecm_db_model_inbox->getSelectionValue($list->descipline)."</td>
                <td>".@$prjectdisplay."</td>
                <td>".$this->ecm_db_model_inbox->getSelectionValue($list->category)."</td>
                <td>".$list->name_pcb."</td>    
                <td>".$list->reason."</td>    
                <td>".$this->employeedetails->getName($list->createdby)."</td>
                <td>".date('d-m-Y',strtotime($list->date))."</td>       	
                <td>".@join(',',@$projectassigned)."</td>       	
                </tr>";
            
            $i++;
        } 
        if($empcode !=''){
            $this->load->view('inbox/ecmlist',$nav_tools);//both alternate and alternate part view same
        }else{
            $this->load->view('error');
        }
    //}
     $this->load->view('footer');
    }
   
    function ecmreqdata(){
    
    $data['title']="ME List";
        //$empcode=$this->employeedetails->getEmpcodeFromMd5($this->uri->segment(3));
        $empcode=$this->session->userdata("user_id");
        //$emp_ncrpty=$this->employeedetails->getMd5FromEmp($empcode);
        $data['empcode']=$empcode;
        $data['employeedetails']=$this->employeedetails->getEmployeeName($empcode);
        $data['empDept']=  $this->employeedetails->getDept($empcode);
        $data['navigationmenu']=$this->navigationmenu->navigationTabs();
        $this->load->view('header',$data);

        $titleData['title']="";
        $this->load->view('title',$titleData);
        
          $getAdminList=$this->ecm_db_model_inbox->getreqdata(813,$empcode); //print_r($getAdminList);
          $nav_tools['hod']=$empcode;
          $i=1;$nav_tools['tr']=''; 
       foreach($getAdminList as $sub_list)
        {
            $getFields_qry=$this->ecm_db_model_inbox->getrequest($sub_list->requestno);
            foreach($getFields_qry as $list);
            
            $getFields_qryli=$this->ecm_db_model_inbox->getreviewiditemlist($sub_list->requestno,$sub_list->reviewid);//print_r();
            foreach($getFields_qryli as $listna);
            
            $prjectdisplay="";     
            $getitemList=$this->ecm_db_model->getitemlist($sub_list->requestno,'4'); //to get all records under HOD  from db
            foreach($getitemList as $itemList){
            $projectassigned=array();
            $bert=explode(',',$itemList->header);
            for($qe=0;$qe<count($bert);$qe++){
                array_push($projectassigned,$this->employeedetails->getName($bert[$qe]));
                }
                $prjectdisplay.="<b>".$this->ecm_db_model->getprojectnamenew($itemList->itemcategory)."</b>  -  ".$this->ecm_db_model->getprojectnamenew($itemList->revno)."<br/>";
            }
                
            $nav_tools['tr'].="<tr>
                <td>".date('m',strtotime($list->date)).date('y',strtotime($list->date))." - ".$list->ecrno." - ".$this->ecm_db_model_inbox->getshortcutnameValue($list->descipline)."
                    <br /><a href='".base_url()."index.php/ecm/ecmreqdata/".$list->requestno."/".$sub_list->hid."/".@$listna->reviewtype."'>View</a></td>
                <td>".$this->ecm_db_model_inbox->getSelectionValue($list->descipline)."</td>
                <td>".@$prjectdisplay."</td>
                <td>".$this->ecm_db_model_inbox->getSelectionValue($list->category)."</td>
                <td>".@$list->name_pcb."</td>    
                <td>".$list->reason."</td>    
                <td>".$this->employeedetails->getName($list->createdby)."</td>
                <td>".date('d-m-Y',strtotime($list->date))."</td>       	
                <td>".@join(',',@$projectassigned)."</td>       	
                </tr>";
            
            $i++;
            
            
        } 
        if($empcode !=''){
            $this->load->view('inbox/ecmlist',$nav_tools);//both alternate and alternate part view same
        }else{
            $this->load->view('error');
        }
    //}
     $this->load->view('footer');
    }
    function attachmentdwn()
    {
        $file=$this->uri->segment(4);
        $file_ext=explode('.',$file);
        $this->load->helper('download');
        $path=file_get_contents(getcwd().'/application/views/attachments/ECM/USERDOC/'.$file);
        //force_download($file,$path);
        force_download('ECM.'.$file_ext[1],$path);
        
    }
/**/
    
} //End of class

?>
