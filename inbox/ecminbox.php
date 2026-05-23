<?php
class ecminbox extends CI_Controller
{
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
         $this->load->model('associatemodel');
          if($this->session->userdata("user_id")==''){
            redirect(base_url());
        } 
//          if($this->session->userdata("user_id")!='903916'){
//            die();
//        }
    }
    function ecmapproval()
    {
        $data['title']="ME Approval";
        $empcode=$this->session->userdata("user_id");
        $data['empcode']=$empcode;
        $data['employeedetails']=$this->employeedetails->getEmployeeName($empcode);
        $data['empDept']=  $this->employeedetails->getDept($empcode);
        $data['navigationmenu']=$this->navigationmenu->navigationTabs();
        $this->load->view('header',$data);
        $titleData['title']="";
        $this->load->view('title',$titleData);
        $getAdminApproval=$this->ecm_db_model_inbox->getapproval($empcode);
        echo $this->db->last_query();
        //print_r($getAdminApproval);
        $i=0;$nav_tools['tr']='';
        foreach ($getAdminApproval as $sub_list) {
            if(@$getAdminList[$i-1]->requestno == @$sub_list->requestno && $i !='0'){ $i++; }else{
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
                    $reviewch=$this->ecm_db_model->getreviewcnt(@$sub_list->requestno);
                    foreach($reviewch as $row);//print_r($reviewch);
                    if(@$row->CNT=='0' || empty($reviewch)){
                        $status_ecr.="ECR REVIEW PENDING<br/>";
                    }else{
                        $status_ecr.="ECR REVIEW COMPLETED<br/>".$this->ecm_db_model_inbox->getSelectionValue($row->reviewoutcome)."<br/>";
                        if($row->reviewtype=='427')
                        {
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
                            if(in_array('438',@$reviewoutcomesubdr)=='1'){ 
                                $status_ecr="";
                                $status_ecr.="ME ECAD  DESIGNER REVIEW PENDING";    
                            }
                        }elseif(@$row->reviewtype=='492' || @$row->type=='513'){
                            $status_ecr="";$status_ecr.="ME ECAD  DESIGNER REVIEW COMPLETED<br/>".$this->ecm_db_model_inbox->getSelectionValue(@$row->reviewoutcome)."<br/>";
                            $extecadstatus=$this->ecm_db_model->getinitemlist5(@$sub_list->requestno,'489,490,491,488,512,513,514,552,561,562');
                            if(@$row->reviewoutcome=='495' && !empty($extecadstatus)){ 
                                $status_ecr.="ECAD POSTING PENDING";    
                            }
                    
                            $extecadstatusli=$this->ecm_db_model->getecadcnt(@$sub_list->requestno,1);
                            if(@$extecadstatusli  !='0'){
                                $status_ecr="";
                                $status_ecr.="UNDER ECAD";  
                            }elseif(@$extecadstatusli=='0'){
                                $status_ecr="";
                                $extecadstatuslitr=$this->ecm_db_model->getecadcnt(@$sub_list->requestno,2);
                                if(@$extecadstatuslitr !='0'){
                                    $status_ecr.="ECAD COMPLETED"; 
                                }else{
                                    $status_ecr.="LAYOUT UNDER VERIFICATION"; 
                                } 
                            }
                        }
                    }
                    $cldd="";
                    $cntdesigner=$this->ecm_db_model->getdesigncnt(@$sub_list->requestno);
                    if(@$cntdesigner==1 && !empty($cntdesigner)){ 
                        $status_ecr="UNDER DESIGNER CLEARANCE";
                    }
                    if(@$cntdesigner==2 && !empty($cntdesigner)){
                        $status_ecr="DESIGNER CLEARANCE RECEIVED";
                        $cldd='style="color:#33cc00;"';//ffff99
                    }
                    if(@$cntdesigner==3 && !empty($cntdesigner)){ 
                        $status_ecr="DESIGNER CLEARANCE RECEIVED";
                        $cldd='style="color:#999900;"';// 
                    }
                    $cntplanndesigner3=$this->ecm_db_model->getplanningcnt(@$sub_list->requestno,3);
                    if(@$cntplanndesigner3 !=0 && !empty($cntplanndesigner3)){ 
                        $cldd="";
                        $status_ecr="RETURN TO ME FROM MATERIAL";
                    }
                    $cntplanndesigner2=$this->ecm_db_model->getplanningcnt(@$sub_list->requestno,2);
                    if(@$cntplanndesigner2 !=0 && !empty($cntplanndesigner2)){ 
                        $cldd="";
                        $status_ecr="RETURN TO ME FROM PLANNING";
                    }
                    $cntplanndesigner=$this->ecm_db_model->getplanningcnt(@$sub_list->requestno,1);
                    if(@$cntplanndesigner !=0 && !empty($cntplanndesigner)){ 
                        $cldd="";
                        $status_ecr="UNDER PLANNING IMPACT CLEARANCE";
                    }
                    $cntplanndesigner4=$this->ecm_db_model->getplanningcnt(@$sub_list->requestno,4);
                    if(@$cntplanndesigner4 >=1 && !empty($cntplanndesigner4)){ 
                        $status_ecr="";$cldd="";
                        $status_ecr="PLANNING IMPACT CLEARANCE RECEIVED";
                        $cntplanndesigner=$this->ecm_db_model->getplanningcnt(@$sub_list->requestno,1);
                        if(@$cntplanndesigner !=0 && !empty($cntplanndesigner)){ 
                            $status_ecr="";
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
                    // 910655
                    $stnd_data = $this->ecm_db_model->getreviewiditemlistlastest($list->requestno, 2060);
                      foreach (@$stnd_data as  $data)
                ;
            $feild_trls =  (@$data->feild_trls == '1') ? 'Required' : 'Not Required';
            $n = @$data->feild_trls; $feild_trls_hod='';
            if($n !=''){
            $feild_trls_hod = "<select id='feild_trls$i' name='feild_trls$i'  onchange='feild_trls($i,$n)'>
                         <option value=''>--SELECT--</option>
                         <option value='1'>Required</option>
                         <option value='2'>Not Required</option>
                            </select>";
                         }
                    // 910655
                    $assign = "<br><select id='tagact$i' name='tagact$i'  style='' onchange='act($i)' >
                         <option value=''>--SELECT--</option>
                         <option value='2'>Approved</option>
                         <option value='3'>Revert</option>
                         <option value='4'>Reject</option>
                            </select>
                         <span><textarea id='reason$i' name='reason$i' style='display:none'></textarea></span>";
                    //    <td>".date('d-m-Y',strtotime($list->date))."</td>  
                        $add =  $this->ecm_db_model->bom_plandcst($list->requestno,"89,92");
                        $del =  $this->ecm_db_model->bom_plandcst($list->requestno,"90,93");
                        //  echo $this->db->last_query();exit;
                    $nav_tools['tr'].="<tr>
                            <td ".@$clcd.">".date('m',strtotime($list->date)).date('y',strtotime($list->date))." - ".$list->ecrno." - ".$this->ecm_db_model_inbox->getshortcutnameValue($list->descipline)."<br />
                            <a href='".base_url()."index.php/ecm/ecmrequest/".urlencode(base64_encode($list->requestno))."/50'>View</a></td>
                            <td>".$this->ecm_db_model_inbox->getSelectionValue($list->descipline)."</td>
                            <td>".@$prjectdisplay."</td>
                            <td>".$this->ecm_db_model_inbox->getSelectionValue($list->category)."</td>
                            <td>".@$list->name_pcb."</td>    
                            <td>".$list->reason."</td>    
                            <td>".$this->employeedetails->getName($list->createdby)."</td>
                            <td>".@$add."</td>
                            <td>".@$del."<input type='hidden' name='del_qty$i' id='del_qty$i' value=".$del."></td>         
                            <td><font ".@$cldd.">".@$status_ecr."</font></td>
                            <td >".@$feild_trls."</td>
                            <td>".$feild_trls_hod."</td>
                            <td>".$assign."
                            <input type='text' name='ack$i' value='$list->requestno' hidden>
                            <input type='text' name='createby$i' value='$list->createdby' hidden></td>
                            
                            </tr>";
                    $i++; 
        }
    } 
        $nav_tools['cnt']=$i;
        if($empcode !=''){
            $this->load->view('inbox/ecmhodlist',$nav_tools);//both alternate and alternate part view same
        }else{
            $this->load->view('error');
        }
        $this->load->view('footer');
    }
    function ecmrevertlist()
    {
        $data['title']="ME Revert List";
        $empcode=$this->session->userdata("user_id");
        $data['empcode']=$empcode;
        $data['employeedetails']=$this->employeedetails->getEmployeeName($empcode);
        $data['empDept']=  $this->employeedetails->getDept($empcode);
        $data['navigationmenu']=$this->navigationmenu->navigationTabs();
        $this->load->view('header',$data);
        $titleData['title']="";
        $this->load->view('title',$titleData);
        $getAdminApproval=$this->ecm_db_model_inbox->geteditlist($empcode);
        //print_r($getAdminApproval);
        $i=0;$nav_tools['tr']='';
        foreach ($getAdminApproval as $sub_list) {
            if(@$getAdminList[$i-1]->requestno == @$sub_list->requestno && $i !='0'){ $i++; }else{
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
                    $reviewch=$this->ecm_db_model->getreviewcnt(@$sub_list->requestno);
                    foreach($reviewch as $row);//print_r($reviewch);
                    if(@$row->CNT=='0' || empty($reviewch)){
                        $status_ecr.="ECR REVIEW PENDING<br/>";
                    }else{
                        $status_ecr.="ECR REVIEW COMPLETED<br/>".$this->ecm_db_model_inbox->getSelectionValue($row->reviewoutcome)."<br/>";
                        if($row->reviewtype=='427')
                        {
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
                            if(in_array('438',@$reviewoutcomesubdr)=='1'){ 
                                $status_ecr="";
                                $status_ecr.="ME ECAD  DESIGNER REVIEW PENDING";    
                            }
                        }elseif(@$row->reviewtype=='492' || @$row->type=='513'){
                            $status_ecr="";$status_ecr.="ME ECAD  DESIGNER REVIEW COMPLETED<br/>".$this->ecm_db_model_inbox->getSelectionValue(@$row->reviewoutcome)."<br/>";
                            $extecadstatus=$this->ecm_db_model->getinitemlist5(@$sub_list->requestno,'489,490,491,488,512,513,514,552,561,562');
                            if(@$row->reviewoutcome=='495' && !empty($extecadstatus)){ 
                                $status_ecr.="ECAD POSTING PENDING";    
                            }
                    
                            $extecadstatusli=$this->ecm_db_model->getecadcnt(@$sub_list->requestno,1);
                            if(@$extecadstatusli  !='0'){
                                $status_ecr="";
                                $status_ecr.="UNDER ECAD";  
                            }elseif(@$extecadstatusli=='0'){
                                $status_ecr="";
                                $extecadstatuslitr=$this->ecm_db_model->getecadcnt(@$sub_list->requestno,2);
                                if(@$extecadstatuslitr !='0'){
                                    $status_ecr.="ECAD COMPLETED"; 
                                }else{
                                    $status_ecr.="LAYOUT UNDER VERIFICATION"; 
                                } 
                            }
                        }
                    }
                    $cldd="";
                    $cntdesigner=$this->ecm_db_model->getdesigncnt(@$sub_list->requestno);
                    if(@$cntdesigner==1 && !empty($cntdesigner)){ 
                        $status_ecr="UNDER DESIGNER CLEARANCE";
                    }
                    if(@$cntdesigner==2 && !empty($cntdesigner)){
                        $status_ecr="DESIGNER CLEARANCE RECEIVED";
                        $cldd='style="color:#33cc00;"';//ffff99
                    }
                    if(@$cntdesigner==3 && !empty($cntdesigner)){ 
                        $status_ecr="DESIGNER CLEARANCE RECEIVED";
                        $cldd='style="color:#999900;"';// 
                    }
                    $cntplanndesigner3=$this->ecm_db_model->getplanningcnt(@$sub_list->requestno,3);
                    if(@$cntplanndesigner3 !=0 && !empty($cntplanndesigner3)){ 
                        $cldd="";
                        $status_ecr="RETURN TO ME FROM MATERIAL";
                    }
                    $cntplanndesigner2=$this->ecm_db_model->getplanningcnt(@$sub_list->requestno,2);
                    if(@$cntplanndesigner2 !=0 && !empty($cntplanndesigner2)){ 
                        $cldd="";
                        $status_ecr="RETURN TO ME FROM PLANNING";
                    }
                    $cntplanndesigner=$this->ecm_db_model->getplanningcnt(@$sub_list->requestno,1);
                    if(@$cntplanndesigner !=0 && !empty($cntplanndesigner)){ 
                        $cldd="";
                        $status_ecr="UNDER PLANNING IMPACT CLEARANCE";
                    }
                    $cntplanndesigner4=$this->ecm_db_model->getplanningcnt(@$sub_list->requestno,4);
                    if(@$cntplanndesigner4 >=1 && !empty($cntplanndesigner4)){ 
                        $status_ecr="";$cldd="";
                        $status_ecr="PLANNING IMPACT CLEARANCE RECEIVED";
                        $cntplanndesigner=$this->ecm_db_model->getplanningcnt(@$sub_list->requestno,1);
                        if(@$cntplanndesigner !=0 && !empty($cntplanndesigner)){ 
                            $status_ecr="";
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
                // echo count($result);
                $nav_tools['tr'].="<tr>
                            <td>".date('m',strtotime($list->date)).date('y',strtotime($list->date))." - ".$list->ecrno." - ".$this->ecm_db_model_inbox->getshortcutnameValue($list->descipline)."<br />
                            <a href='".base_url()."index.php/ecm/ecmdraftrequest/".urlencode(base64_encode($list->requestno))."/2/50'>Edit</a></td>
                            <td>".$this->ecm_db_model_inbox->getSelectionValue($list->descipline)."</td>
                            <td>".@$prjectdisplay."</td>
                            <td>".$this->ecm_db_model_inbox->getSelectionValue($list->category)."</td>
                            <td>".@$list->name_pcb."</td>    
                            <td>".$list->reason."</td>    
                            <td>".$this->employeedetails->getName($list->createdby)."</td>
                            <td>".date('d-m-Y',strtotime($list->date))."</td>           
                            <td><font ".@$cldd.">".@$status_ecr."</font></td>
                            <td><textarea readonly>" . $list->hod_comment . "</textarea>
                            <input type='text' name='ack$i' value='$list->requestno' hidden>
                            <input type='text' name='createby$i' value='$list->createdby' hidden>
                            </td>
                            </tr>";
                    $i++; 
        }
    } 
        $nav_tools['cnt']=$i;
        if($empcode !=''){
            $this->load->view('inbox/ecmeditlist',$nav_tools);//both alternate and alternate part view same
        }else{
            $this->load->view('error');
        }
        $this->load->view('footer');
    }
    function ecmlist()
    {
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
        $getAdminList=$this->ecm_db_model_inbox->getlist($empcode);
        $nav_tools['cnt']= count($getAdminList);
         echo $this->db->last_query();
        // print_r($getAdminList);exit; //to get all records under HOD  from db
        $nav_tools['hod']=$empcode;
        $i=0;$nav_tools['tr']=''; 
        foreach($getAdminList as $sub_list)
        {
            if(@$getAdminList[$i-1]->requestno == @$sub_list->requestno && $i !='0'){ $i++; }else{
                $getFields_qry=$this->ecm_db_model_inbox->getrequest($sub_list->requestno);
                // echo $this->db->last_query();
                foreach($getFields_qry as $list);
                $prjectdisplay="";     
                $projectmain = $this->ecm_db_model->getitemlist($sub_list->requestno, 4);
                $assignedto_code = array();

                foreach ($projectmain as $projectmainlist) {
                    // $prjectdisplay .= "<b>" . $this->ecm_db_model->getprojectnamenew($projectmainlist->itemcategory) . "</b>  -  " . $this->ecm_db_model->getprojectnamenew($projectmainlist->revno) . "<br/>";
                    if (!empty($projectmainlist->header)) {
                        $listgr = explode(',', $projectmainlist->header);
                        for ($lk = 0; $lk < count($listgr); $lk++) {
                            if (!empty($listgr[$lk])) {
                                array_push($assignedto_code,  $this->employeedetails->getName($listgr[$lk]));
                            }
                        }
                    }
                }
                $proj1 = array_unique($assignedto_code);
                $proj1 =  implode(',', $proj1);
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
                    $reviewch=$this->ecm_db_model->getreviewcnt(@$sub_list->requestno);
                    // echo $this->db->last_query();
                    foreach($reviewch as $row);//print_r($reviewch);
                    if(@$row->CNT=='0' || empty($reviewch)){
                        $status_ecr.="ECR REVIEW PENDING<br/>";
                    }else{
                        $status_ecr.="ECR REVIEW COMPLETED<br/>".$this->ecm_db_model_inbox->getSelectionValue($row->reviewoutcome)."<br/>";
                        if($row->reviewtype=='427')
                        {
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
                            if(in_array('438',@$reviewoutcomesubdr)=='1'){ 
                                $status_ecr="";
                                $status_ecr.="ME ECAD  DESIGNER REVIEW PENDING";    
                            }
                        }elseif(@$row->reviewtype=='492' || @$row->type=='513'){
                            $status_ecr="";$status_ecr.="ME ECAD  DESIGNER REVIEW COMPLETED<br/>".$this->ecm_db_model_inbox->getSelectionValue(@$row->reviewoutcome)."<br/>";
                            $extecadstatus=$this->ecm_db_model->getinitemlist5(@$sub_list->requestno,'489,490,491,488,512,513,514,552,561,562');
                            if(@$row->reviewoutcome=='495' && !empty($extecadstatus)){ 
                                $status_ecr.="ECAD POSTING PENDING";    
                            }
                    
                            $extecadstatusli=$this->ecm_db_model->getecadcnt(@$sub_list->requestno,1);
                            if(@$extecadstatusli  !='0'){
                                $status_ecr="";
                                $status_ecr.="UNDER ECAD";  
                            }elseif(@$extecadstatusli=='0'){
                                $status_ecr="";
                                $extecadstatuslitr=$this->ecm_db_model->getecadcnt(@$sub_list->requestno,2);
                                if(@$extecadstatuslitr !='0'){
                                    $status_ecr.="ECAD COMPLETED"; 
                                }else{
                                    $status_ecr.="LAYOUT UNDER VERIFICATION"; 
                                } 
                            }
                        }
                    }
                    $cldd="";
                    $cntdesigner=$this->ecm_db_model->getdesigncnt(@$sub_list->requestno);
                    if(@$cntdesigner==1 && !empty($cntdesigner)){ 
                        $status_ecr="UNDER DESIGNER CLEARANCE";
                    }
                    if(@$cntdesigner==2 && !empty($cntdesigner)){
                        $status_ecr="DESIGNER CLEARANCE RECEIVED";
                        $cldd='style="color:#33cc00;"';//ffff99
                    }
                    if(@$cntdesigner==3 && !empty($cntdesigner)){ 
                        $status_ecr="DESIGNER CLEARANCE RECEIVED";
                        $cldd='style="color:#999900;"';// 
                    }
                    $cntplanndesigner3=$this->ecm_db_model->getplanningcnt(@$sub_list->requestno,3);
                    if(@$cntplanndesigner3 !=0 && !empty($cntplanndesigner3)){ 
                        $cldd="";
                        $status_ecr="RETURN TO ME FROM MATERIAL";
                    }
                    $cntplanndesigner2=$this->ecm_db_model->getplanningcnt(@$sub_list->requestno,2);
                    if(@$cntplanndesigner2 !=0 && !empty($cntplanndesigner2)){ 
                        $cldd='style="background:yellow;"';
                        $status_ecr="RETURN TO ME FROM PLANNING";
                    }
                    $cntplanndesigner=$this->ecm_db_model->getplanningcnt(@$sub_list->requestno,1);
                    if(@$cntplanndesigner !=0 && !empty($cntplanndesigner)){ 
                        $cldd="";
                        $status_ecr="UNDER PLANNING IMPACT CLEARANCE";
                    }
                    $cntplanndesigner4=$this->ecm_db_model->getplanningcnt(@$sub_list->requestno,4);
                    // echo $cntplanndesigner4;
                    if(@$cntplanndesigner4 >=1 && !empty($cntplanndesigner4)){ 
                        $status_ecr="";$cldd="";
                        $status_ecr="PLANNING IMPACT CLEARANCE RECEIVED";
                        $cntplanndesigner=$this->ecm_db_model->getplanningcnt(@$sub_list->requestno,1);
                        if(@$cntplanndesigner !=0 && !empty($cntplanndesigner)){ 
                            $status_ecr="";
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
                    
                    if($list->ehs==1){
                        $clcd='style="background-color:red;"';
                    }
                    $nav_tools['tr'].="<tr>
                            <!--<td>".date('m',strtotime($list->date)).date('y',strtotime($list->date))." - ".$list->ecrno." - ".$this->ecm_db_model_inbox->getshortcutnameValue($list->descipline)."<br />
                            <a href='".base_url()."index.php/ecm/ecmrequest/".urlencode(base64_encode($list->requestno))."'>View</a></td>-->
                            <td ".@$clcd.">".date('m',strtotime($list->date)).date('y',strtotime($list->date))." - ".$list->ecrno." - ".$this->ecm_db_model_inbox->getshortcutnameValue($list->descipline)."<br />
                            <a href='".base_url()."index.php/ecm/ecmrequest/".urlencode(base64_encode($list->requestno))."'>View</a></td>
                            <td>".$this->ecm_db_model_inbox->getSelectionValue($list->descipline).$list->ehs."</td>
                            <td>".@$prjectdisplay."</td>
                            <td>".$this->ecm_db_model_inbox->getSelectionValue($list->category)."</td>
                            <td>".@$list->name_pcb."</td>    
                            <td>".$list->reason."</td>    
                            <td>".$this->employeedetails->getName($list->createdby)."</td>
                            <td>".date('d-m-Y',strtotime($list->date))."</td>           
                            <td><font ".@$clTd.">".@$td."</font></td>
                            <td>".@$stageofi."</td>
                            <td ".@$cldd."><font ".@$cldd.">".@$status_ecr."</font></td>
                            <td>".@$proj1."</td>
                            </tr>";
                    $i++;
            }
        } 
        if($empcode !=''){
            $this->load->view('inbox/ecmlistme',$nav_tools);//both alternate and alternate part view same
        }else{
            $this->load->view('error');
        }
        $this->load->view('footer');
    }
    
    function ecmdraft()
    {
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
        
        $getAdminList=$this->ecm_db_model_inbox->getrequeststatus('1'); 
        echo $this->db->last_query();
        //to get all records under HOD  from db
        $nav_tools['hod']=$empcode;
        $i=1;$nav_tools['tr']=''; 
        foreach($getAdminList as $list)
        {
           $nav_tools['tr'].="<tr>
                <td>".date('m',strtotime($list->date)).date('y',strtotime($list->date))." - ".$list->ecrno." - ".$this->ecm_db_model_inbox->getshortcutnameValue($list->descipline)."<br />
                    <a href='".base_url()."index.php/ecm/ecmdraftrequest/".urlencode(base64_encode($list->requestno))."/0'>View</a></td>
                <td>".$this->ecm_db_model_inbox->getSelectionValue($list->category)."</td>
                <td>-</td>
                <td>".$this->ecm_db_model_inbox->getSelectionValue($list->descipline)."</td>
                <td>".@$list->name_pcb."</td><td>".$list->reason."</td>    
                <td>".$this->employeedetails->getName($list->createdby)."</td>
                <td>".date('d-m-Y',strtotime($list->date))."</td>
                <td><input type='hidden'  name='remove_value[]' value='".$list->requestno."'/>
                   <input type='checkbox'  name='remove_ecm".$i."' value='".$list->requestno."'/></td>
                </tr>";
            
            $i++;
        } 
        if($empcode !=''){
            $this->load->view('inbox/ecmlist',$nav_tools);//both alternate and alternate part view same
        }else{
            $this->load->view('error');
        }
        $this->load->view('footer');
    }
    
    function ecmrejectlist()
    {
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
        
        $getAdminList=$this->ecm_db_model_inbox->getrejectstatus(460,$empcode);
         //print_r($getAdminList);
        echo $this->db->last_query();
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
                    <br /><a href='".base_url()."index.php/ecm/ecmreject/".urlencode(base64_encode($list->requestno))."/".urlencode(base64_encode($sub_list->hid))."/".urlencode(base64_encode(@$listna->reviewtype))."'>View</a></td>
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
        $this->load->view('footer');
    }
    
    function ecmlinerejectlist()
    {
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
        echo $this->db->last_query();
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
            // print_r($getitemList);
            // echo $this->db->last_query(); exit;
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
                    <br /><a href='".base_url()."index.php/ecm/ecmlinereject/".urlencode(base64_encode($list->requestno))."/".urlencode(base64_encode($sub_list->hid))."/".urlencode(base64_encode($sub_list->userstatus))."/".urlencode(base64_encode($sub_list->repeatid))."'>View</a></td>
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
        $this->load->view('footer');
    }
    
    function ecmbomlist()
    {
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
        
        $getAdminList=$this->ecm_db_model_inbox->getbomstatusnew(475); //print_r($getAdminList);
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
                    <br /><a href='".base_url()."index.php/ecm/ecmbom/".urlencode(base64_encode($list->requestno))."/".urlencode(base64_encode($sub_list->hid))."/".urlencode(base64_encode($sub_list->userstatus))."/".urlencode(base64_encode($sub_list->repeatid))."'>View</a></td>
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
    
    function ecmproductionlist()
    {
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
        // echo $this->db->last_query();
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
            foreach($getitemList as $itemList)
            {
                $projectassigned=array();
                $bert=explode(',',$itemList->header);
                for($qe=0;$qe<count($bert);$qe++){
                    array_push($projectassigned,$this->employeedetails->getName($bert[$qe]));
                }
                $prjectdisplay.="<b>".$this->ecm_db_model->getprojectnamenew($itemList->itemcategory)."</b>  -  ".$this->ecm_db_model->getprojectnamenew($itemList->revno)."<br/>";
            }               
            $nav_tools['tr'].="<tr>
                <td>".date('m',strtotime($list->date)).date('y',strtotime($list->date))." - ".$list->ecrno." - ".$this->ecm_db_model_inbox->getshortcutnameValue($list->descipline)."
                    <br /><a href='".base_url()."index.php/ecm/ecmprodfeedback/".urlencode(base64_encode($list->requestno))."/".urlencode(base64_encode($sub_list->hid))."/".urlencode(base64_encode($sub_list->userstatus))."'>View</a></td>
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
        $this->load->view('footer');
    }
    
    function ecmplanninglist()
    {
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
            foreach($getitemList as $itemList)
            {
                $projectassigned=array();
                $bert=explode(',',$itemList->header);
                for($qe=0;$qe<count($bert);$qe++){
                    array_push($projectassigned,$this->employeedetails->getName($bert[$qe]));
                }
                $prjectdisplay.="<b>".$this->ecm_db_model->getprojectnamenew($itemList->itemcategory)."</b>  -  ".$this->ecm_db_model->getprojectnamenew($itemList->revno)."<br/>";
            }
                
            $nav_tools['tr'].="<tr>
                <td>".date('m',strtotime($list->date)).date('y',strtotime($list->date))." - ".$list->ecrno." - ".$this->ecm_db_model_inbox->getshortcutnameValue($list->descipline)."
                    <br /><a href='".base_url()."index.php/ecm/ecmplanningdata/".urlencode(base64_encode($list->requestno))."/".urlencode(base64_encode($sub_list->hid))."/".urlencode(base64_encode($sub_list->lineitemno))."'>View</a></td>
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
        $this->load->view('footer');
    }
    
    function ecmdesinerlist()
    {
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
        
        $getAdminList=$this->ecm_db_model_inbox->ecmdesinerlist(524,$empcode);
         echo $this->db->last_query(); 
        //print_r($getAdminList);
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
            foreach($getitemList as $itemList)
            {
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
                    <br /><a href='".base_url()."index.php/ecm/ecmdesinerclearance/".urlencode(base64_encode($list->requestno))."/".urlencode(base64_encode($sub_list->hid))."/".urlencode(base64_encode($sub_list->repeatid))."'>View</a></td>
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
        $this->load->view('footer');
    }
    
    function ecmecadpostinglist()
    {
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
        
        $getAdminList=$this->ecm_db_model_inbox->getplanningstatus(536,$this->employeedetails->getDeptCode($empcode));
        //  echo $this->db->last_query();
      
        //print_r($getAdminList);
        $nav_tools['hod']=$empcode;
        $i=1;$nav_tools['tr']=''; 
        foreach($getAdminList as $sub_list)
        {
            // $getsubList=$this->ecm_db_model_inbox->getplanningsubstatus($sub_list->requestno);
            // foreach($getsubList as $getsubList1);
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
                    <br /><a href='".base_url()."index.php/ecm/ecmecaddata/".urlencode(base64_encode($list->requestno))."/".urlencode(base64_encode($sub_list->hid))."/".urlencode(base64_encode($sub_list->repeatid))."'>View</a></td>
                <td>".$this->ecm_db_model_inbox->getSelectionValue($list->descipline)."</td>
                <td>".@$prjectdisplay."</td>
                <td>".$this->ecm_db_model_inbox->getSelectionValue($list->category)."</td>
                <td>".$list->name_pcb."</td>    
                <td>".$list->reason."</td>    
                <td>".$this->employeedetails->getName($list->createdby)."</td>
                <td>".date('d-m-Y H:i:s',strtotime($sub_list->date))."</td>           
                <td>".@join(',',@$projectassigned)."</td>           
                </tr>";
            
            $i++;
        } 
        if($empcode !=''){
            $this->load->view('inbox/ecmlist',$nav_tools);//both alternate and alternate part view same
        }else{
            $this->load->view('error');
        }
        $this->load->view('footer');
    }
    
    function ecmidfdetails()
    {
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
        
        $getAdminList=$this->ecm_db_model_inbox->getproductstatus(555,$this->employeedetails->getDeptCode($empcode));
        //  echo $this->db->last_query(); 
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
                    <br /><a href='".base_url()."index.php/ecm/ecmidfdata/".urlencode(base64_encode($list->requestno))."/".urlencode(base64_encode($sub_list->hid))."/".urlencode(base64_encode($sub_list->repeatid))."'>View</a></td>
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
        // 910655
 @$stnd_data = $this->ecm_db_model->getreviewiditemlistlastest($requestno, 2060);
foreach (@$stnd_data as $data)
;
 $nav_tools['exterprob_comm'] = !empty(@$data->exterprob_comm) ? $data->exterprob_comm : '';
 $nav_tools['designerfeedback'] = (@$data->designerfeedback == '1') ? 'YES' : 'NO';

 $nav_tools['product_prf'] = (@$data->product_prf == '1') ? 'YES' : 'NO';
 $nav_tools['product_prf_comm'] = !empty(@$data->product_prf_comm) ? $data->product_prf_comm : '';

 $nav_tools['legal_req'] = (@$data->legal_req == '1') ? 'YES' : 'NO';
$nav_tools['legal_req_comm'] = !empty(@$data->legal_req_comm) ? $data->legal_req_comm : '';

 $nav_tools['failurestatus'] = (@$data->failurestatus == '1') ? 'YES' : 'NO';
 $nav_tools['against_failure'] = !empty(@$data->against_failure) ? $data->against_failure : '';

 $nav_tools['feild_trls'] = (@$data->feild_trls == '1') ? 'Required' : 'Not Required';
 $nav_tools['feild_trls_txt'] = !empty(@$data->feild_trls_txt) ? $data->feild_trls_txt : '';
 $nav_tools['month_valid'] = @$data->month_valid; 
// 910655
        if($empcode !=''){
            $this->load->view('inbox/ecmlist',$nav_tools);//both alternate and alternate part view same
        }else{
            $this->load->view('error');
        }
        $this->load->view('footer');
    }
    
    function ecmecaddesignerdetails()
    {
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
        
        $getAdminList=$this->ecm_db_model_inbox->ecmdesinerlist(535,$empcode);
         echo $this->db->last_query();
          //print_r($getAdminList);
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
                    <br /><a href='".base_url()."index.php/ecm/ecmecaddesignerdetails/".urlencode(base64_encode($list->requestno))."/".urlencode(base64_encode($sub_list->hid))."/".urlencode(base64_encode($sub_list->repeatid))."'>View</a></td>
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
        $this->load->view('footer');
    }
    
    function planningfai()
    {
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
                    <br /><a href='".base_url()."index.php/ecm/planningfai/".urlencode(base64_encode($list->requestno))."/".urlencode(base64_encode($sub_list->hid))."/'>View</a></td>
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
    function planningfaisap()
    {    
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
        echo $this->db->last_query();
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
                    <br /><a href='".base_url()."index.php/ecm/planningfaisap/".urlencode(base64_encode($list->requestno))."/".urlencode(base64_encode($sub_list->hid))."/'>View</a></td>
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
        
          $getAdminList=$this->ecm_db_model_inbox->faidept($this->employeedetails->getDeptCode($empcode)); 
          
        //   print_r($getAdminList);
        //   exit;
        
        //    echo $this->db->last_query();exit;

          $nav_tools['hod']=$empcode;
          $i=1;$nav_tools['tr']=''; 
       foreach($getAdminList as $sub_list)
        {
            $getFields_qry=$this->ecm_db_model_inbox->getrequest($sub_list->requestno);
            //echo $this->db->last_query();
            if(count($getFields_qry)>0){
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
                    <br />".$this->ecm_db_model->getFaiDept($sub_list->horizantal)."<br><a href='".base_url()."index.php/ecm/ecmfaidept/".urlencode(base64_encode($list->requestno))."'>View</a></td>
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
        } 
        if($empcode !=''){
            $this->load->view('inbox/ecmlist',$nav_tools);//both alternate and alternate part view same
        }else{
            $this->load->view('error');
        }
    //}
     $this->load->view('footer');
    }
    
    function faimeconfirmation()
    {    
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
                    <br /><a href='".base_url()."index.php/ecm/faimeconfirmation/".urlencode(base64_encode($list->requestno))."'>View</a></td>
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
        $this->load->view('footer');
    }
    
    function faidesignerconfirmation()
    {    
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
        echo $this->db->last_query();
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
                    <br /><a href='".base_url()."index.php/ecm/faidesignermeconfirmation/".urlencode(base64_encode($list->requestno))."'>View</a></td>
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
    
    function faincconfirmation()
    {    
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
                    <br /><a href='".base_url()."index.php/ecm/faincmeconfirmation/".urlencode(base64_encode($list->requestno))."'>View</a></td>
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
    
    function planningconfirmation()
    {    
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
        
          $getAdminList=$this->ecm_db_model_inbox->planningconfirmation();
           echo $this->db->last_query();
        //     print_r($getAdminList);
          $nav_tools['hod']=$empcode;
          $i=1;$nav_tools['tr']=''; 
       foreach($getAdminList as $sub_list)
        {
            $getFields_qry=$this->ecm_db_model_inbox->getrequest($sub_list->requestno);
            // echo $this->db->last_query();exit;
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
        
            $getemList=$this->ecm_db_model->getplanningcolor('1304,1106',$list->requestno,'710,2077',$sub_list->repeatid);
            // echo $this->db->last_query();exit;
          
            // foreach($get_iar as $get_iar_list);
            foreach($getemList as $getemListli);
            if(@$getemListli->lineitemno=='717'){ 
                $cl='style="background:#ccffcc;"'; }
            elseif(@$getemListli->lineitemno=='716'){ 
                $cl='style="background:#ffccff;"'; }
            elseif(@$getemListli->lineitemno=='2078'){ 
                $cl='style="background:grey;"'; }
                
             
            if(empty($getemList)){
               $cl=""; 
            }
             
            
            $c2='';
            if($sub_list->repeatid>1){
                $getemListgt=$this->ecm_db_model->dashboardrepeatbom($list->requestno,$sub_list->repeatid);
                if($getemListgt>0){ $c2='style="background:#ffdddd;"';  }
            }
            
            $nav_tools['tr'].="<tr >
                <td ".@$cl.">".date('m',strtotime($list->date)).date('y',strtotime($list->date))." - ".$list->ecrno." - ".$this->ecm_db_model_inbox->getshortcutnameValue($list->descipline)."
                    <br /><a href='".base_url()."index.php/ecm/planningmeconfirmation/".urlencode(base64_encode($list->requestno))."/".urlencode(base64_encode($sub_list->hid))."/".urlencode(base64_encode($sub_list->repeatid))."'>View</a></td>
                <td ".@$c2.">".$this->ecm_db_model_inbox->getSelectionValue($list->displine_plan)."</td>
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
            
              $getAdminList=$this->ecm_db_model_inbox->materailconfirmation(); 
              echo $this->db->last_query();
              //print_r($getAdminList);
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
                        <br /><a href='".base_url()."index.php/ecm/materailmeconfirmation/".urlencode(base64_encode($list->requestno))."/".urlencode(base64_encode($sub_list->hid))."/".urlencode(base64_encode($sub_list->repeatid))."'>View</a></td>
                    <td>".$this->ecm_db_model_inbox->getSelectionValue($list->descipline)."</td>
                    <td>".@$prjectdisplay."</td>
                    <td>".$this->ecm_db_model_inbox->getSelectionValue($list->category)."</td>
                    <td>".$list->name_pcb."</td>    
                    <td>".$list->reason."</td>    
                    <td>".$this->employeedetails->getName($list->createdby)."</td>
                    <td>".date('d-m-Y',strtotime($sub_list->date))."</td>           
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
                    <br /><a href='".base_url()."index.php/ecm/ecmenduser/".urlencode(base64_encode($list->requestno))."/".urlencode(base64_encode($sub_list->repeatid))."'>View</a></td>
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
         echo $this->db->last_query();
          //echo count($getAdminList);
          $nav_tools['hod']=$empcode;
          $i=1;$nav_tools['tr']=''; 
       foreach($getAdminList as $sub_list)
        {
            $getFields_qry=$this->ecm_db_model_inbox->getrequest($sub_list->requestno);
            foreach($getFields_qry as $list){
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
                    <br /><a href='".base_url()."index.php/ecm/ecminov/".urlencode(base64_encode($list->requestno))."/".urlencode(base64_encode($sub_list->repeatid))."'>View</a></td>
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
                    <br /><a href='".base_url()."index.php/ecm/ecmestimation/".urlencode(base64_encode($list->requestno))."/".urlencode(base64_encode($sub_list->hid))."/".urlencode(base64_encode($sub_list->repeatid))."'>View</a></td>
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
                    <br /><a href='".base_url()."index.php/ecm/ecmplanstatusview/".urlencode(base64_encode($list->requestno))."/".urlencode(base64_encode($sub_list->hid))."/".urlencode(base64_encode($sub_list->repeatid))."'>View</a></td>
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
          echo $this->db->last_query();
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
                    <br /><a href='".base_url()."index.php/ecm/ecmiarview/".urlencode(base64_encode($list->requestno))."/".urlencode(base64_encode($sub_list->hid))."/".urlencode(base64_encode($sub_list->repeatid))."'>View</a></td>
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
                    <br /><a href='".base_url()."index.php/ecm/ecmiarview1/".urlencode(base64_encode($list->requestno))."/NO/".urlencode(base64_encode($sub_list->itemcategory))."'>View</a></td>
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
                    <br /><a href='".base_url()."index.php/ecm/ecmiarview1/".urlencode(base64_encode($list->requestno))."/".$sub_list->hid."/".urlencode(base64_encode($sub_list->repeatid))."/view'>View</a></td>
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
        //   echo $this->db->last_query();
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
                    <br /><a href='".base_url()."index.php/ecm/ecmreqdata/".urlencode(base64_encode($list->requestno))."/".urlencode(base64_encode($sub_list->hid))."/".urlencode(base64_encode(@$listna->reviewtype))."'>View</a></td>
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
    function pdfuserconfirmation(){
    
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
        
          $getAdminList=$this->ecm_db_model_inbox->ecmpdfuserlist(1516); 
        //   echo $this->db->last_query();exit;
          //print_r($getAdminList);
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
                    <br /><a href='".base_url()."index.php/ecm/ecmpdfuser/".urlencode(base64_encode($list->requestno))."/".urlencode(base64_encode($sub_list->repeatid))."'>View</a></td>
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
    function attachmentdwn()
    {
        $file=$this->uri->segment(4);
        $file_ext=explode('.',$file);
        $this->load->helper('download');
        $path=file_get_contents(getcwd().'/application/views/attachments/ECM/MAILATTACHMENTS/'.$file);
        //force_download($file,$path);
        force_download('ECM.'.$file_ext[1],$path);
        // ob_end_clean();
        // $this->load->helper('download');
        // $slno = $this->uri->segment(4);
        // $main_tr_endlist = $this->ecm_db_model->getatt($slno);
        // $filename = $main_tr_endlist[0]['attachment'];

        // $path = file_get_contents(getcwd() . '/application/views/attachments/ECM/MAILATTACHMENTS/' . $filename);
        // force_download($filename, $path);
        
    }
    function draftdelete(){
    
    $remove_value=$this->input->post('remove_value');
        for($v=0;$v<count($remove_value);$v++){
            $remove_ecm=$this->input->post('remove_ecm'.($v+1)) ? 1 : 0;
            if($remove_ecm=='1'){  $arraymain=array('delete1'=>'1'); $this->ecm_db_model->ecmupdate($arraymain,$remove_value[$v]); }
        }
    redirect('inbox/ecminbox/ecmdraft');   
    }
    function rcalist(){
        $data['title']="ME List";
        $empcode=$this->session->userdata("user_id");
        $data['empcode']=$empcode;
        $data['employeedetails']=$this->employeedetails->getEmployeeName($empcode);
        $data['empDept']=  $this->employeedetails->getDept($empcode);
        $data['navigationmenu']=$this->navigationmenu->navigationTabs();
        $this->load->view('header',$data);

        $titleData['title']="";
        $this->load->view('title',$titleData);
        
          $getAdminList=$this->ecm_db_model_inbox->ecmrcalist(); //print_r($getAdminList);
        //   echo $this->db->last_query();
          $nav_tools['hod']=$empcode;
          $i=1;$nav_tools['tr']=''; 
          //echo count($getAdminList);
       foreach($getAdminList as $sub_list)
        {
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
                
            $nav_tools['tr'].="<tr>
                <td>".date('m',strtotime($list->date)).date('y',strtotime($list->date))." - ".$list->ecrno." - ".$this->ecm_db_model_inbox->getshortcutnameValue($list->descipline)."
                    <br /><a href='".base_url()."index.php/ecm/ecmracaedit/".urlencode(base64_encode($sub_list->requestno))."/".urlencode(base64_encode($sub_list->itemno))."'>View</a></td>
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
            $this->load->view('inbox/ecmrca_list',$nav_tools);
        }else{
            $this->load->view('error');
        }
    //}
     $this->load->view('footer');

    }
function ecmHod()
{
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
        
        $getAdminList=$this->ecm_db_model_inbox->getlist($empcode); //to get all records under HOD  from db
        $nav_tools['hod']=$empcode;
        $i=0;$nav_tools['tr']=''; 
        foreach($getAdminList as $sub_list)
        {
            if(@$getAdminList[$i-1]->requestno == @$sub_list->requestno && $i !='0'){ $i++; }else{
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
                    $reviewch=$this->ecm_db_model->getreviewcnt(@$sub_list->requestno);
                    foreach($reviewch as $row);//print_r($reviewch);
                    if(@$row->CNT=='0' || empty($reviewch)){
                        $status_ecr.="ECR REVIEW PENDING<br/>";
                    }else{
                        $status_ecr.="ECR REVIEW COMPLETED<br/>".$this->ecm_db_model_inbox->getSelectionValue($row->reviewoutcome)."<br/>";
                        if($row->reviewtype=='427')
                        {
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
                            if(in_array('438',@$reviewoutcomesubdr)=='1'){ 
                                $status_ecr="";
                                $status_ecr.="ME ECAD  DESIGNER REVIEW PENDING";    
                            }
                        }elseif(@$row->reviewtype=='492' || @$row->type=='513'){
                            $status_ecr="";$status_ecr.="ME ECAD  DESIGNER REVIEW COMPLETED<br/>".$this->ecm_db_model_inbox->getSelectionValue(@$row->reviewoutcome)."<br/>";
                            $extecadstatus=$this->ecm_db_model->getinitemlist5(@$sub_list->requestno,'489,490,491,488,512,513,514,552,561,562');
                            if(@$row->reviewoutcome=='495' && !empty($extecadstatus)){ 
                                $status_ecr.="ECAD POSTING PENDING";    
                            }
                    
                            $extecadstatusli=$this->ecm_db_model->getecadcnt(@$sub_list->requestno,1);
                            if(@$extecadstatusli  !='0'){
                                $status_ecr="";
                                $status_ecr.="UNDER ECAD";  
                            }elseif(@$extecadstatusli=='0'){
                                $status_ecr="";
                                $extecadstatuslitr=$this->ecm_db_model->getecadcnt(@$sub_list->requestno,2);
                                if(@$extecadstatuslitr !='0'){
                                    $status_ecr.="ECAD COMPLETED"; 
                                }else{
                                    $status_ecr.="LAYOUT UNDER VERIFICATION"; 
                                } 
                            }
                        }
                    }
                    $cldd="";
                    $cntdesigner=$this->ecm_db_model->getdesigncnt(@$sub_list->requestno);
                    if(@$cntdesigner==1 && !empty($cntdesigner)){ 
                        $status_ecr="UNDER DESIGNER CLEARANCE";
                    }
                    if(@$cntdesigner==2 && !empty($cntdesigner)){
                        $status_ecr="DESIGNER CLEARANCE RECEIVED";
                        $cldd='style="color:#33cc00;"';//ffff99
                    }
                    if(@$cntdesigner==3 && !empty($cntdesigner)){ 
                        $status_ecr="DESIGNER CLEARANCE RECEIVED";
                        $cldd='style="color:#999900;"';// 
                    }
                    $cntplanndesigner3=$this->ecm_db_model->getplanningcnt(@$sub_list->requestno,3);
                    if(@$cntplanndesigner3 !=0 && !empty($cntplanndesigner3)){ 
                        $cldd="";
                        $status_ecr="RETURN TO ME FROM MATERIAL";
                    }
                    $cntplanndesigner2=$this->ecm_db_model->getplanningcnt(@$sub_list->requestno,2);
                    if(@$cntplanndesigner2 !=0 && !empty($cntplanndesigner2)){ 
                        $cldd="";
                        $status_ecr="RETURN TO ME FROM PLANNING";
                    }
                    $cntplanndesigner=$this->ecm_db_model->getplanningcnt(@$sub_list->requestno,1);
                    if(@$cntplanndesigner !=0 && !empty($cntplanndesigner)){ 
                        $cldd="";
                        $status_ecr="UNDER PLANNING IMPACT CLEARANCE";
                    }
                    $cntplanndesigner4=$this->ecm_db_model->getplanningcnt(@$sub_list->requestno,4);
                    if(@$cntplanndesigner4 >=1 && !empty($cntplanndesigner4)){ 
                        $status_ecr="";$cldd="";
                        $status_ecr="PLANNING IMPACT CLEARANCE RECEIVED";
                        $cntplanndesigner=$this->ecm_db_model->getplanningcnt(@$sub_list->requestno,1);
                        if(@$cntplanndesigner !=0 && !empty($cntplanndesigner)){ 
                            $status_ecr="";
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
                    $nav_tools['tr'].="<tr>
                            <!--<td>".date('m',strtotime($list->date)).date('y',strtotime($list->date))." - ".$list->ecrno." - ".$this->ecm_db_model_inbox->getshortcutnameValue($list->descipline)."<br />
                            <a href='".base_url()."index.php/ecm/ecmrequest/".$list->requestno."'>View</a></td>-->
                            <td ".@$clcd.">".date('m',strtotime($list->date)).date('y',strtotime($list->date))." - ".$list->ecrno." - ".$this->ecm_db_model_inbox->getshortcutnameValue($list->descipline)."<br />
                            <a href='".base_url()."index.php/ecm/ecmrequest/".urlencode(base64_encode($list->requestno))."'>View</a></td>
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
        $this->load->view('footer');
    }
    function fai(){
        $getAdminLit=$this->ecm_db_model_inbox->fai('ecr_v2_revw'); 
        //  print_r($getAdminLit);
        foreach ($getAdminLit as $sub_list) {
            $getAdminList = $this->ecm_db_model->getrequest($sub_list->requestno); //to get all records under HOD  from db
            foreach ($getAdminList as $list)
                ;
            $body = "";
            $p_days = $this->ecm_db_model->getnoofcompleteddays(date("Y-m-d", strtotime($sub_list->timestamp)), date('Y-m-d'));
         
            $function_type = $this->ecm_db_model->getshortcutnameValue($list->descipline);
            $cc ="";
            $cc .= "," . $this->ecrassignedpersonsemail($sub_list->requestno, $function_type) . "," . $this->employeedetails->getMailId(902128);
            $to = '';
            $body .= $this->commonmail($list, $p_days, $sub_list->requestno);
            $subject = "" . date('m', strtotime($list->date)) . date('y', strtotime($list->date)) . " - " . $list->ecrno . " - " . $function_type . " - FAI-Pending days-" . $p_days;
            $mailArray = array('from' => "noreply@medha.com", 'to' => $to, 'cc' => $cc, 'bcc' => "neelimak@medha.com", 'subject' => $subject, 'body' => $body);
            //  print_r($mailArray);exit;
            $this->utilities->sendingmail($mailArray);
        }
    }
    function commonmail($list, $p_days, $requestno)
    {
        $body = "";
        $projects = array();
        $projectccv = array();
        $getitemList = $this->ecm_db_model->getitemlist($requestno, '4'); //to get all records under HOD  from db
        foreach ($getitemList as $itemList) {
            $explodeproject = explode(',', $itemList->header);
            for ($dq = 0; $dq < count($explodeproject); $dq++) {
                array_push($projectccv, $this->employeedetails->getMailId($explodeproject[$dq]));
            }
            //array_push($projects,$this->ecm_db_model->getprojectname($itemList->itemcategory));
            array_push($projects, $this->ecm_db_model->getprojectnamenew($itemList->itemcategory));
        }

        //   echo  $tme."<br>";
        $body .= '<html><body style="background-color: #F8F8FF; ">';
        $body .= 'Dear Associate, ';
        $body .= '<br> <b>Pending days: ' . $p_days;
        $body .= '</b><br> ECR 

  ' . date('m', strtotime($list->date)) . date('y', strtotime($list->date)) . " - " . $list->ecrno . " - " . $this->ecm_db_model->getshortcutnameValue($list->descipline) . '  is Pending for your Action and Kindly clear at the earliest to proceed further.</br><table style="width:100%;">
      <tr style="background-color: #e3e3e3;">
          <td align="center"><b>Requester</b></td>
          <td align="center"><b>Department</b></td>
          <td align="center"><b>Module/ PCB/ Unit Name</b></td>
      </tr>
      <tr>
          <td align="center">' . $this->employeedetails->getName($list->createdby) . '</td>
          <td align="center">' . $this->employeedetails->getDept($list->createdby) . '</td>
          <td align="center">' . $list->name_pcb . '</td>
      </tr>
      <tr style="background-color: #e3e3e3;">
          <td align="center"><b>Project</b></td>
          <td align="center"><b>Category</b></td>
          <td align="center"><b>Reason for change</b></td>
      </tr>
      <tr>
          <td align="center">' . join(',', $projects) . '</td>
          <td align="center">' . $this->ecm_db_model->getSelectionValue($list->category) . '</td>
          <td align="center">' . $list->reason . '</td>
      </tr>
      </table><br>';
        $body .= "<b>Actions can be performed through MOS dashboard</b>";
        // echo "<br>";
        $body .= '<br>Regards,<br>';
        $body .= '<em>ECM TEAM</em>';
        $body .= '</body></html><br><br>';
        return $body;
    }
    function ecrassignedpersonsemail($requestno, $function_type)
    {
        $cc = "";
        $assignedto = array();
        $get_comb = str_split($function_type);
        for ($i = 0; $i < count($get_comb); $i++) {
            $ele = strtoupper($get_comb[$i]);
            if ($ele == 'E') {
                array_push($assignedto, $this->employeedetails->getMailId(902128));
            } else if ($ele == 'M') {
                array_push($assignedto, $this->employeedetails->getMailId(900064));
            } else if ($ele == 'A') {
                array_push($assignedto, $this->employeedetails->getMailId(902295));
            } else if ($ele == 'T') {
                array_push($assignedto, $this->employeedetails->getMailId(900509));
            }
        }
        $projectmain = $this->ecm_db_model->getitemlist($requestno, 4);
        $sttime = "";
        foreach ($projectmain as $projectmainlist) {
            if (!empty($projectmainlist->header)) {
                $listgr = explode(',', $projectmainlist->header);
                for ($lk = 0; $lk < count($listgr); $lk++) {
                    array_push($assignedto, $this->employeedetails->getMailId($listgr[$lk]));
                }
            }
        }
        $cc .= join(',', array_unique(@$assignedto));
        return $cc;
    }
    function faippap(){
        $getAdminLit=$this->ecm_db_model_inbox->faippap('ecr_v2_hsty'," and `status`='601' and (`comment` ='' or `comment` IS NULL)"); 
        //  print_r($getAdminLit);
    //   echo $this->db->last_query();exit;
        foreach ($getAdminLit as $sub_list) {
            // $createdby=$this->db->query("SELECT `createdby` FROM `ecr_v2_main` where `requestno`=".$sub_list->requestno." and `delete1`='0'")->row()->createdby;
            $getAdminList = $this->ecm_db_model->getrequest($sub_list->requestno); //to get all records under HOD  from db
            foreach ($getAdminList as $list);
            $body = "";
            $p_days = $this->ecm_db_model->getnoofcompleteddays(date("Y-m-d", strtotime($sub_list->date)), date('Y-m-d'));
            $function_type = $this->ecm_db_model->getshortcutnameValue($list->descipline);
            $cc ="";
            $to = $this->employeedetails->getMailId(903106).','.$this->employeedetails->getMailId(902215).','.$this->employeedetails->getMailId(901111).','.$this->employeedetails->getMailId(902991);
            //One more associate to be add for posting associate
             $cc .= $this->ecrassignedpersonsemail($sub_list->requestno, $function_type).",".$this->employeedetails->getMailId($list->createdby);
           
            $body .= $this->commonmail($list, $p_days, $sub_list->requestno);
            $subject = "ECR:" . date('m', strtotime($list->date)) . date('y', strtotime($list->date)) . " - " . $list->ecrno . " - " . $function_type . " -for FAI at Planning confirmation Pending days-" . $p_days;
             $mailArray = array('from' => "noreply@medha.com", 'to' => $to, 'cc' => $cc, 'bcc' => "neelimak@medha.com", 'subject' => $subject, 'body' => $body);
        //   print_r($mailArray);exit;
             $this->utilities->sendingmail($mailArray);
        }
    }

    function ecadposting(){
        $getAdminLit=$this->ecm_db_model_inbox->ecadposting('ecr_v2_hsty'," and `status`='601' and (`comment` ='' or `comment` IS NULL)");
        //  echo $this->db->last_query();exit;
        foreach ($getAdminLit as $sub_list) {
            $getAdminList = $this->ecm_db_model->getrequest($sub_list->requestno); //to get all records under HOD  from db
            foreach ($getAdminList as $list);
            $body = "";
            $p_days = $this->ecm_db_model->getnoofcompleteddays(date("Y-m-d", strtotime($sub_list->date)), date('Y-m-d'));
            $function_type = $this->ecm_db_model->getshortcutnameValue($list->descipline);
            $cc ="";
            $mgr = $this->employeedetails->getHodCode($sub_list->associate);
            $targetcount=$this->target_date_tab($sub_list->requestno,array(44,45,46,47,48,49));
            // echo "<br>";exit;
            if($targetcount>0){
              
                $timee=date('Y-m-d', strtotime($this->ecm_db_model->kpidays($sub_list->date , $targetcount)));
                $pe_days = $this->ecm_db_model->getnoofcompleteddays(  $timee, date('Y-m-d'));
                // echo $this->db->last_query();
                //   echo $sub_list->requestno."</br>";exit;
                if ($pe_days >= 1) {
                    $cc .= "," . $this->employeedetails->getMailId($this->employeedetails->getHodCode($mgr));
                }
                if ($pe_days > 3) {
                    $cc .= "," . $this->employeedetails->getMailId($this->employeedetails->getHodCode($this->employeedetails->getHodCode($mgr)));
                }
                if ($pe_days > 5) {
                    $cc .= "," . $this->employeedetails->getMailId($this->employeedetails->getHodCode($this->employeedetails->getHodCode($this->employeedetails->getHodCode($mgr))));
                }
            }
            $cc .= $this->ecrassignedpersonsemail($sub_list->requestno, $function_type).",".$this->employeedetails->getMailId($list->createdby).",".$this->employeedetails->getMailId(900031);
            $toarray=array(900513,902478,902037,910036,901778,903451);
            $to = "madhubabup@medha.com, chandrashekarp@medha.com, sucharithap@medha.com, sukanyar@medha.com,joshuat@medha.com, venkatreddyk@medha.com, sasilathat@medha.com,vijayar@medha.com";
            $body .= $this->commonmail($list, $p_days, $sub_list->requestno);
            $subject = "ECR:" . date('m', strtotime($list->date)) . date('y', strtotime($list->date)) . " - " . $list->ecrno . " - " . $function_type . " -ECAD-Project-Posting-". $targetcount."Pending days-" . $p_days;
            $mailArray = array('from' => "noreply@medha.com", 'to' => $to, 'cc' => $cc, 'bcc' => "abhinayv@medha.com", 'subject' => $subject, 'body' => $body);
             print_r($mailArray);
            // $this->utilities->sendingmail($mailArray);
        }

    }
    function ecadidf(){
        $getAdminLit=$this->ecm_db_model_inbox->ecadidf('ecr_v2_hsty'," and `status`='555' and (`comment` ='' or `comment` IS NULL)");
        // echo $this->db->last_query();
        foreach ($getAdminLit as $sub_list) {
            $getAdminList = $this->ecm_db_model->getrequest($sub_list->requestno); //to get all records under HOD  from db
            foreach ($getAdminList as $list);
            $body = "";
            $p_days = $this->ecm_db_model->getnoofcompleteddays(date("Y-m-d", strtotime($sub_list->date)), date('Y-m-d'));
            $function_type = $this->ecm_db_model->getshortcutnameValue($list->descipline);
            $cc ="";
            $mgr = $this->employeedetails->getHodCode(907644);
     
      
            $targetcount=$this->target_date_tab($sub_list->requestno,array(46));
            // echo "<br>";exit;
            if($targetcount>0){
                $timee=date('Y-m-d', strtotime($this->ecm_db_model->kpidays($sub_list->date , $targetcount)));
                $pe_days = $this->ecm_db_model->getnoofcompleteddays($timee, date('Y-m-d'));
                // echo $this->db->last_query();
                //   echo $sub_list->requestno."</br>";exit;
                if ($pe_days >= 1) {
                    $cc .= "," . $this->employeedetails->getMailId($this->employeedetails->getHodCode($mgr));
                }
                if ($pe_days > 3) {
                    $cc .= "," . $this->employeedetails->getMailId($this->employeedetails->getHodCode($this->employeedetails->getHodCode($mgr)));
                }
                if ($pe_days > 5) {
                    $cc .= "," . $this->employeedetails->getMailId($this->employeedetails->getHodCode($this->employeedetails->getHodCode($this->employeedetails->getHodCode($mgr))));
                }
            }
            $cc .= "," . $this->ecrassignedpersonsemail($sub_list->requestno, $function_type) . "," . $this->employeedetails->getMailId(902128). "," . $this->employeedetails->getMailId( $mgr );
            $to = $this->employeedetails->getMailId(907644);
            $body .= $this->commonmail($list, $p_days, $sub_list->requestno);
            $subject = "ECR:" . date('m', strtotime($list->date)) . date('y', strtotime($list->date)) . " - " . $list->ecrno . " - " . $function_type . "-ECAD IDF-Pending days-" . $p_days;
            $mailArray = array('from' => "noreply@medha.com", 'to' => $to, 'cc' => $cc, 'bcc' => "neelimak@medha.com", 'subject' => $subject, 'body' => $body);
             print_r($mailArray);
            // $this->utilities->sendingmail($mailArray);
        }
     

    }
  
    function target_date_tab($requestno,$reviewid){
        $getbgList=$this->ecm_db_model->gethistorydesigner(968,$requestno);
        $no_days=0;
        foreach($getbgList as $getbgListli){
            $no_days=0;
            $arrray_last=array();
            $getbgListtr=$this->ecm_db_model->gettargetdisplay_rev($requestno,$getbgListli->repeatid,1011,implode(",",$reviewid));
            // echo $this->db->last_query();
            foreach($getbgListtr as $getbgListtrew){
                $aa="<tr class='tddifsds".$getbgListli->hid."' style=' background-color: #F0F8FF;'>
                <td>".$this->ecm_db_model->getSelectiontypeValue($getbgListtrew->reviewid)."</td>
                <td>".$this->ecm_db_model->getSelectiontypeValueshort($getbgListtrew->reviewid)."</td>
                <td>".$getbgListtrew->userstatus."</td>
                <td></td><td></td><td></td> 
                     </tr>"; 
                $no_days+=$getbgListtrew->userstatus;
                array_push($arrray_last,$getbgListtrew->reviewid);
            }
         }
        // echo $no_days;exit;
         return  $no_days;
       }
    function ecm_confirmation (){
        $data['title']="ECM Confirmation";
        $empcode=$this->session->userdata("user_id");
        $data['empcode']=$empcode;
        $data['employeedetails']=$this->employeedetails->getEmployeeName($empcode);
        $data['empDept']=  $this->employeedetails->getDept($empcode);
        $data['navigationmenu']=$this->navigationmenu->navigationTabs();
        $this->load->view('header',$data);
        $titleData['title']="";
        $this->load->view('title',$titleData);
        $getAdminApproval=$this->ecm_db_model_inbox->getecr_confm($empcode);
         echo $this->db->last_query();
        // exit;
        //print_r($getAdminApproval);
        $i=0;$nav_tools['tr']='';
        foreach ($getAdminApproval as $sub_list) {
            if(@$getAdminList[$i-1]->requestno == @$sub_list->requestno && $i !='0'){ $i++; }else{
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
                    $reviewch=$this->ecm_db_model->getreviewcnt(@$sub_list->requestno);
                    foreach($reviewch as $row);//print_r($reviewch);
                    if(@$row->CNT=='0' || empty($reviewch)){
                        $status_ecr.="ECR REVIEW PENDING<br/>";
                    }else{
                        $status_ecr.="ECR REVIEW COMPLETED<br/>".$this->ecm_db_model_inbox->getSelectionValue($row->reviewoutcome)."<br/>";
                        if($row->reviewtype=='427')
                        {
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
                            if(in_array('438',@$reviewoutcomesubdr)=='1'){ 
                                $status_ecr="";
                                $status_ecr.="ME ECAD  DESIGNER REVIEW PENDING";    
                            }
                        }elseif(@$row->reviewtype=='492' || @$row->type=='513'){
                            $status_ecr="";$status_ecr.="ME ECAD  DESIGNER REVIEW COMPLETED<br/>".$this->ecm_db_model_inbox->getSelectionValue(@$row->reviewoutcome)."<br/>";
                            $extecadstatus=$this->ecm_db_model->getinitemlist5(@$sub_list->requestno,'489,490,491,488,512,513,514,552,561,562');
                            if(@$row->reviewoutcome=='495' && !empty($extecadstatus)){ 
                                $status_ecr.="ECAD POSTING PENDING";    
                            }
                    
                            $extecadstatusli=$this->ecm_db_model->getecadcnt(@$sub_list->requestno,1);
                            if(@$extecadstatusli  !='0'){
                                $status_ecr="";
                                $status_ecr.="UNDER ECAD";  
                            }elseif(@$extecadstatusli=='0'){
                                $status_ecr="";
                                $extecadstatuslitr=$this->ecm_db_model->getecadcnt(@$sub_list->requestno,2);
                                if(@$extecadstatuslitr !='0'){
                                    $status_ecr.="ECAD COMPLETED"; 
                                }else{
                                    $status_ecr.="LAYOUT UNDER VERIFICATION"; 
                                } 
                            }
                        }
                    }
                    $cldd="";
                    $cntdesigner=$this->ecm_db_model->getdesigncnt(@$sub_list->requestno);
                    if(@$cntdesigner==1 && !empty($cntdesigner)){ 
                        $status_ecr="UNDER DESIGNER CLEARANCE";
                    }
                    if(@$cntdesigner==2 && !empty($cntdesigner)){
                        $status_ecr="DESIGNER CLEARANCE RECEIVED";
                        $cldd='style="color:#33cc00;"';//ffff99
                    }
                    if(@$cntdesigner==3 && !empty($cntdesigner)){ 
                        $status_ecr="DESIGNER CLEARANCE RECEIVED";
                        $cldd='style="color:#999900;"';// 
                    }
                    $cntplanndesigner3=$this->ecm_db_model->getplanningcnt(@$sub_list->requestno,3);
                    if(@$cntplanndesigner3 !=0 && !empty($cntplanndesigner3)){ 
                        $cldd="";
                        $status_ecr="RETURN TO ME FROM MATERIAL";
                    }
                    $cntplanndesigner2=$this->ecm_db_model->getplanningcnt(@$sub_list->requestno,2);
                    if(@$cntplanndesigner2 !=0 && !empty($cntplanndesigner2)){ 
                        $cldd="";
                        $status_ecr="RETURN TO ME FROM PLANNING";
                    }
                    $cntplanndesigner=$this->ecm_db_model->getplanningcnt(@$sub_list->requestno,1);
                    if(@$cntplanndesigner !=0 && !empty($cntplanndesigner)){ 
                        $cldd="";
                        $status_ecr="UNDER PLANNING IMPACT CLEARANCE";
                    }
                    $cntplanndesigner4=$this->ecm_db_model->getplanningcnt(@$sub_list->requestno,4);
                    if(@$cntplanndesigner4 >=1 && !empty($cntplanndesigner4)){ 
                        $status_ecr="";$cldd="";
                        $status_ecr="PLANNING IMPACT CLEARANCE RECEIVED";
                        $cntplanndesigner=$this->ecm_db_model->getplanningcnt(@$sub_list->requestno,1);
                        if(@$cntplanndesigner !=0 && !empty($cntplanndesigner)){ 
                            $status_ecr="";
                            $status_ecr="UNDER PLANNING IMPACT CLEARANCE";
                            $cldd='style="color:#999900;"';//
                        }
                    }
                    $clcd="";  $clTd="";  
                    $getiList=$this->ecm_db_model->getcolorcode(@$list->requestno,2);
                    if(!empty($getiList)){ $clcd='style="background:#ccccff;"'; }
                    $d2=date('d-m-Y');
                    if((date('Y-m-d',strtotime(@$td)) < date('Y-m-d',strtotime($d2))) && @$td !='PENDING'){
                        $clTd='style="color:#ff66ff;"';
                    }
                    $assign = "<br><select id='tagact$i' name='tagact$i' onchange='act($i)'>
                         <option value=''>--SELECT--</option>
                         <option value='2'>Approved</option>
                         <option value='3'>Revert</option>
                         <option value='4'>Reject</option>
                            </select>
                         <span><textarea id='reason$i' name='reason$i' style='display:none'></textarea></span>";
                    $nav_tools['tr'].="<tr>
                            <td ".@$clcd.">".date('m',strtotime(@$list->date)).date('y',strtotime(@$list->date))." - ".@$list->ecrno." - ".$this->ecm_db_model_inbox->getshortcutnameValue(@$list->descipline)."<br />
                            <a target='_blank' href='" . base_url() . "index.php/inbox/ecminbox/ecr_confrm_edit/" . urlencode(base64_encode(@$list->requestno)) . "/" .urlencode(base64_encode(@$sub_list->hid)). "/".$sub_list->associate."'>EDIT</a></td>
                            <td>".$this->ecm_db_model_inbox->getSelectionValue(@$list->descipline)."</td>
                            <td>".@$prjectdisplay."</td>
                            <td>".$this->ecm_db_model_inbox->getSelectionValue(@$list->category)."</td>
                            <td>".@$list->name_pcb."</td>    
                            <td>".@$list->reason."</td>    
                            <td>".$this->employeedetails->getName(@$list->createdby)."</td>
                            <td>".$this->employeedetails->getName(@$sub_list->associate)."</td>
                            <td>".date('d-m-Y',strtotime(@$list->date))."</td>           
                            <td><font ".@$cldd.">".@$status_ecr."</font></td>
                           
                            </tr>";
                    $i++; 
        }
    } 
        $nav_tools['cnt']=$i;
        if($empcode !=''){
            $this->load->view('inbox/ecmhodlist',$nav_tools);
        }else{
            $this->load->view('error');
        }
        $this->load->view('footer');

    }
    function ecr_confrm_edit(){
        if ($this->session->userdata('user_id') == '') {
            redirect(base_url());
        }
        $data['title'] = "ECM LIST";
        $empcode = $this->session->userdata("user_id");
        $data['empcode'] = $empcode;
        $data['employeedetails'] = $this->employeedetails->getEmployeeName($empcode);
        $data['empDept'] = $this->employeedetails->getDept($empcode);
        $data['navigationmenu'] = $this->navigationmenu->navigationTabs();
        $this->load->view('header', $data);

        $titleData['title'] = "ECM LIST";
        $this->load->view('title', $titleData);
        $requestno = base64_decode(urldecode($this->uri->segment(4)));
        $nav_tools['hid_confrm'] = base64_decode(urldecode($this->uri->segment(5)));
        $nav_tools['sub_hod'] = $this->uri->segment(4);
    

        $getAdminList = $this->ecm_db_model->getrequest($requestno);
      
        foreach ($getAdminList as $list)
            ;
        $nav_tools['requestno'] = $requestno;
        $nav_tools['category'] = $this->ecm_db_model->getSelectionValue($list->category);
        $nav_tools['descipline'] = $this->ecm_db_model->getSelectionValue($list->descipline);
        $nav_tools['desciplinetext'] = $list->descipline;
        $nav_tools['reason'] = $list->reason;
     
        $nav_tools['hod_code_name'] = "";
        if ($list->hod_code != 0) {
            $nav_tools['hod_code_name'] = $this->employeedetails->getName($list->hod_code);
        }
        $nav_tools['ecrno'] = date('m', strtotime($list->date)) . date('y', strtotime($list->date)) . " - " . $list->ecrno . " - " . $this->ecm_db_model->getshortcutnameValue($list->descipline);
        $nav_tools['createdby'] = $this->employeedetails->getName($list->createdby);
        $nav_tools['dept'] = $this->employeedetails->getDept($list->createdby);
        $nav_tools['timestamp'] = date('d-m-Y', strtotime($list->date));
        $nav_tools['fyi'] = $this->ecm_db_model->getSelectionValue($list->fyi);
        $nav_tools['ehs'] = @$list->ehs;
        $nav_tools['ehsyes'] = @$list->ehsyes; 
        $nav_tools['doc_approval'] =$this->getApprovalby( $list->doc_approval);
        $nav_tools['fyi_check'] = $list->fyi_check;
        $nav_tools['attachment'] = $list->attachment;
        $nav_tools['fyi_value'] = $list->fyi;
        $nav_tools['ref_no'] = $list->ref_no;
        $nav_tools['m_date'] = date('d-m-Y', strtotime($list->m_date));
        $nav_tools['faicat'] = $this->ecm_db_model->getSelectionValue($list->faicat);
        $nav_tools['name_pcb'] = $list->name_pcb;
        $nav_tools['totdetails'] = $this->ecm_db_model->getSelectionValue($list->totdetails);
        $nav_tools['applicable'] = $this->ecm_db_model->getSelectionValue($list->applicable);
        $nav_tools['applicable_value'] = $list->applicable;
        $nav_tools['applicable_attach'] = $list->applicable_attach;
        $nav_tools['root_cause'] = $list->root_cause;
        $nav_tools['field_compatibility_value'] = $this->ecm_db_model->getSelectionValue($list->field_compatibility);
        $nav_tools['field_compatibility'] = $list->field_compatibility;
        $nav_tools['field_compatibility_remarks'] = $list->field_compatibility_remarks;
        $nav_tools['cost_estimation'] = $this->ecm_db_model->getSelectionValue($list->cost_estimation);
        $nav_tools['cost_estimation_remarks'] = $list->cost_estimation;
        $nav_tools['cost_estimation_field'] = $this->ecm_db_model->getSelectionValue($list->cost_estimation_field);
        $nav_tools['supercede'] = @$list->supercede;
        $nav_tools['cpano'] = $list->cpano;
        $nav_tools['approver'] =$this->employeedetails->getName($list->hod_code);

         // 910655
         $nav_tools['hod_confm_clos']='';
         if($list->hod_confm_clos =='2052' || $list->hod_confm_clos =='2053' || $list->hod_confm_clos =='1'){
             $nav_tools['hod_confm_clos'] = "Yes";
         }else{
             $nav_tools['hod_confm_clos'] = "No";
         }
         // 910655
        $superced = $this->ecm_db_model->getrequest(@$list->supercede); //to get all records under HOD  from db
        foreach ($superced as $superced_list)
            ;
        $nav_tools['supercedeecrno'] = date('m', strtotime(@$superced_list->date)) . date('y', strtotime(@$superced_list->date)) . " - " . @$list->supercede . " - " . $this->ecm_db_model->getshortcutnameValue(@$superced_list->descipline);
        $nav_tools['ehs_type'] = $this->ecm_db_model->getSelectionValue($list->ehs_type);
        $nav_tools['ecrtype'] = $this->ecm_db_model->getshortcutnameValue($list->descipline);
        $nav_tools['target_block'] = $this->ecm_db_model->getreviewno($requestno, 427, 434);
        $targetdis = $this->ecm_db_model->gethistoryplanning(968, $requestno); foreach ($targetdis as $targetdisli)
            ;
        if (empty($targetdisli->attachment)) {
            $nav_tools['td'] = "Pending";
        } else {
            $nav_tools['td'] = date('d-m-Y', strtotime(@$targetdisli->attachment));
        }
        $nav_tools['nds'] = @$targetdisli->reviewid;
        $t1 = 1;

        $activetype = "<option value=''>--SELECT--</option>";
        $activetype1 = $this->ecm_db_model->category(403);
        foreach ($activetype1 as $i) {
            $activetype .= "<option value='" . $i->subtype . "' >" . $i->category . "</option>";
        }

        $bomactivetype = $activetype;

        $activetypenew = "<option value=''>--SELECT--</option>";
        $activetypenew .= "<option value='777777'>NOT REQUIRED</option>";
        $activetypenew1 = $this->ecm_db_model->emp_randdmailmaster();
        foreach ($activetypenew1 as $i) {
            $activetypenew .= "<option value='" . $i->empcode . "' >" . $i->empname . "</option>";
        }
        $matcat = "<option value=''>--SELECT--</option>";
        $matcat1 = $this->ecm_db_model->category(471);
        foreach ($matcat1 as $i) {
            $matcat .= "<option value='" . $i->main . "' >" . $i->category . "</option>";
        }

        $bomcat = "<option value=''>--SELECT--</option>";
        $bomcat1 = $this->ecm_db_model->category(479);
        foreach ($bomcat1 as $i) {
            $bomcat .= "<option value='" . $i->main . "' >" . $i->category . "</option>";
        }

        $activites = "<option value=''>--SELECT--</option>";
        $activetype1 = $this->ecm_db_model->category(20);
        foreach ($activetype1 as $i) {
            $activites .= "<option value='" . $i->main . "' >" . $i->category . "</option>";
        }

        $bomactivites = $activites;

        $reviewcomite = "<option value=''>--SELECT--</option>";
        $reviewcomite1 = $this->ecm_db_model->category(463);
        foreach ($reviewcomite1 as $i) {
            $reviewcomite .= "<option value='" . $i->main . "'  >" . $i->category . "</option>";

        }

        $possible1 = "<option value=''>--SELECT--</option>";
        $possible = $this->ecm_db_model->category(787);
        foreach ($possible as $i) {
            $possible1 .= "<option value='" . $i->main . "'  >" . $i->category . "</option>";

        }
        $reviewcomite1 = $reviewcomite;
        $reviewcomite2 = $possible1;
        $reviewcomite3 = $reviewcomite;

        $matarran = "<option value=''>--SELECT--</option>";
        $matarranli = $this->ecm_db_model->category(672);
        foreach ($matarranli as $i) {
            $seleds = ""; //if(@$listli->ivimpact5==$i->main){ $seleds="selected"; }
            $matarran .= "<option value='" . $i->main . "' >" . $i->category . "</option>";
        }

        $activetype = "<option value=''>--SELECT--</option>";
        $activetype1 = $this->ecm_db_model->category(403);
        // echo $this->db->last_query();
        foreach ($activetype1 as $i) {
            $activetype .= "<option value='" . $i->subtype . "' >" . $i->category . "</option>";
        }
        $activename1 = "<option value=''>--SELECT--</option>";
        $activename1li = $this->ecm_db_model->category(403);
        foreach ($activename1li as $i) {
            $activename1 .= "<option value='" . $i->subtype . "' >" . $i->category . "</option>";
        }
        $activename2 = "<option value=''>--SELECT--</option>";
        $activename2li = $this->ecm_db_model->category(403);
        foreach ($activename2li as $i) {
            $activename2 .= "<option value='" . $i->subtype . "' >" . $i->category . "</option>";
        }
        $pcbitem = 0;
        $nav_tools['tab1'] = "";
        $isimmediate = 0;
        $getitemList = $this->ecm_db_model->getitemlist($requestno, '1');
        //    echo $this->db->last_query();
        //to get all records under HOD  from db
        foreach ($getitemList as $itemList) {

            $activetype = str_replace("value='" . $itemList->responsible . "'", "selected value='" . $itemList->responsible . "'", $activetype);
            //$activites=str_replace("value='".$itemList->activites."'","selected value='".$itemList->activites."'",$activites); 


            $dots1 = "";
            if (strlen($this->utilities->getecmShortText($itemList->docno)) > 19) {
                $dots1 = "....." .
                    "<div id='contenthis1" . $t1 . "' class='data-cuttrer1' >
                                     " . $this->utilities->getecmShortText($itemList->docno) . "
                                     </div>";
            }
            $dots2 = "";
            if (strlen($this->ecm_db_model->getSelectionValue($itemList->changedesc)) > 19) {
                $dots2 = "....." .
                    "<div id='contenthis2" . $t1 . "' class='data-cuttrer2'  >
                                     " . $this->ecm_db_model->getSelectionValue($itemList->changedesc) . "
                                     </div>";
            }
            $dots3 = "";
            if (strlen($itemList->details) > 19) {
                $dots3 = "....." .
                    "<div id='contenthis3" . $t1 . "' class='data-cuttrer3'  >
                                     " . $itemList->details . "
                                     </div>";
            }
            $dots4 = "";
            if (strlen($this->ecm_db_model->getSelectionValue($itemList->implementation)) > 19) {
                $dots4 = "....." .
                    "<div id='contenthis4" . $t1 . "' class='data-cuttrer4'  >
                                     " . $this->ecm_db_model->getSelectionValue($itemList->implementation) . "
                                     </div>";
            }
            $sts = "";
            if ($itemList->activites == '389') {
                $sts = $this->ecm_db_model->getSelectionValue($itemList->userstatus);
            }
            $chereq = "";
            if ($itemList->itemcategory == '151' || $itemList->header == '12') {
                $chereq = "<br/><img src='" . base_url() . "public/images/onebit_31.png' class='cursor_pointer'  width='15' height='15' onclick='return typefadebomreview(" . $itemList->itemno . ",1);'/>
                        <!--<img src='" . base_url() . "public/images/delete.png' class='cursor_pointer'  width='15' height='15' onclick='return typefadeoutbomreview(" . $itemList->itemno . ",1);'/>-->
            ";
            }

            if ($itemList->implementation == '83' || $itemList->implementation == '84' || $itemList->implementation == '85' || $itemList->implementation == '379' || $itemList->implementation == '678' || $itemList->implementation == '1694') {
                $isimmediate = 1;
            }

            if ($itemList->header == '343') {
                $pcbitem = 1;
            }
            $cmthd = "hidden";
            if ($itemList->activites == '381' || $itemList->activites == '389') {
                $cmthd = "";
            } //381 389
            $ref = "";
            if (!empty($itemList->referanceno)) {
                $ref = " - <b>" . $itemList->referanceno . "</b>";
            }
            $ecmatr = "";
            if (!empty($itemList->attachment)) {
                $ecmatr = "<a href='" . base_url() . "index.php/inbox/ecminbox/attachmentdwn/" . $itemList->attachment . "'>ECM</a>";
            }
            $document_cat = "";
            if ($this->ecm_db_model->getSelectionValue($itemList->cat_new)) {
                $document_cat = $this->ecm_db_model->getSelectionValue($itemList->cat_new);
            }


            $query_cat = $this->db->query("SELECT * FROM `ecr_v2_mcat` WHERE `type` = 1 AND `delete1` = 0");
            $result = $query_cat->result();
            $selected2 = "selected";
            $category_options = '<option value="" ' . $selected2 . '>SELECT</option>';
            $added_categories = array();

            foreach ($result as $row) {
                // check if the category has already been added
                if (!in_array($row->category, $added_categories)) {
                    $selected = "";

                    if ($document_cat == $row->category) {
                        $selected = "selected";
                        $selected2 = "";
                    }

                    $category_options .= '<option value="' . $row->main . '" ' . $selected . '>' . $row->category . '</option>';
                    $added_categories[] = $row->category; 
                }
            }

            $nav_tools['tab1'] .= "<tr style='height:45px;'>
                                     <td style='width:12%;'>" . $this->ecm_db_model->getSelectionValue($itemList->header) . "</td>
                                     <td style='width:12%;'>" . $this->ecm_db_model->getSelectionValue($itemList->itemcategory) . "</td>
                                     <td style='width:12%;'>" . $itemList->docno . "</td>
                                     <td onclick='return getHistory(" . $t1 . ",1)' onMouseLeave='return hidegetHistory(" . $t1 . ",1)'  style='style='width:20%;'>
                                     " . $this->utilities->getecmShortText($itemList->docno) . "
                                     </td><td>" . $this->utilities->getecmUOMText($itemList->docno) . "</td>
                                     <td style='width:6%;'>" . $this->ecm_db_model->getSelectionValue($itemList->revno) . "</td>
                                     <td onclick='return getHistory(" . $t1 . ",2)' onMouseLeave='return hidegetHistory(" . $t1 . ",2)' style='width:16%;'>
                                         " . $this->ecm_db_model->getSelectionValue($itemList->changedesc) . "<br/>" . @$ref . "
                                     </td>
                                     <td onclick='return getHistory(" . $t1 . ",3)' onMouseLeave='return hidegetHistory(" . $t1 . ",3)' style='width:16%;'>
                                         " . $itemList->details . "
                                     </td>
                                     <td onclick='return getHistory(" . $t1 . ",4)' onMouseLeave='return hidegetHistory(" . $t1 . ",4)' style='width:16%;'>
                                         " . $this->ecm_db_model->getSelectionValue($itemList->implementation) . "
                                     </td>
                                     <td>" . $this->ecm_db_model->getSelectionValue($itemList->cat_new) . "</td>

                                     <td>" . @$ecmatr . "</td>
                                     <td><input type='hidden' id='itemno' name='itemno[]' value='" . $itemList->itemno . "' />
                                         <input type='hidden' id='drwitemno' name='drwitemno[]' value='" . $itemList->itemno . "' />
                                         <input type='hidden' id='doc_cat_new' name='doc_cat_new[]' value='" . $itemList->cat_new . "' />
                                         " . $this->employeedetails->getName(@$itemList->responsible). "</td>
                                  
                                   
                                     <td>" . $sts . "<br/><textarea id='rlinecomments' name='rlinecomments[]' readonly style='width :105px; height:35px;'/>" . $itemList->comment . "</textarea></td>    
                                </tr>";
            $t1++;
            $nav_tools['tab1'] .= "<tr ><td id='" . $itemList->itemno . "' colspan='14' hidden  style='border:none;'></td></tr>";
            $activetype = str_replace("selected", "", $activetype);
            $activites = str_replace("selected", "", $activites);
        }

        $linehistory = "";
        $getitemListtr = $this->ecm_db_model->getlinehistory($requestno);
        if (!empty($getitemListtr)) {
            $linehistory .= "<table border='1' id='borderhide' class='ivoihide" . @$itemList->itemno . "' cellspacing='0' 
                            style=' width : 100%; font-size: 12px;'>
                            <thead  style=' background-color: #E6E6FA; font-weight: bold;'>
                            <tr>
                                        <th>Sl No</th>
                                        <th>Activities</th>
                                        <th>Drg/Doc No</th>
                                        <th>Description</th>
                                        <th>Comments</th>
                                        <th>Attachment</th>
                                        <th>Associate Name</th>
                                        <th>Date & Time</th>
                                        <th>Requestioner Comment</th>
                                        <th>Attachment</th>
                                        <!--<th>Date & Time</th>-->
                                        <th>Target No of Days</th>
                                        <th>No of Days Taken</th>
                                        <th>Reason for Delay</th>
                            </tr></thead>";
            $hn = 1;
            foreach ($getitemListtr as $getitemListtret) {

                if ($getitemListtret->userstatus == 0 && !empty($getitemListtret->lineitemno)) {
                    $getitemgrList = $this->ecm_db_model->getlinelist(@$getitemListtret->lineitemno, 1); //print_r($getitemgrList);
                    foreach ($getitemgrList as $getitemgrLister)
                        ;
                } else {
                    $getitemgrList = $this->ecm_db_model->getlinelist(@$getitemListtret->reviewid, 1); //print_r($getitemgrList);
                    foreach ($getitemgrList as $getitemgrLister)
                        ;
                }

                if (!empty($getitemgrList)) {
                    $acct = "";
                    if ($getitemListtret->userstatus == '0') {
                        $acct = "";
                    } elseif ($getitemListtret->status == '431') {
                        $acct = $this->ecm_db_model->getSelectionValue(@$getitemListtret->userstatus) . " - <b>" . @$getitemListtret->lineitemno . "</b>";
                    } elseif ($getitemListtret->status == '433') {
                        $acct = "<b>" . @$getitemListtret->lineitemno . "</b>";
                    }
                    $trdt = "";
                    if ((@$getitemListtret->status == '433' || @$getitemListtret->status == '431') && !empty($getitemListtret->userstatus)) {
                        $trdt = "2";
                    }

                    $linehistory .= "<tr>
                                    <td>" . @$hn . "</td>
                                    <td>" . $this->ecm_db_model->getSelectionValue(@$getitemListtret->status) . "</td>
                                    <td>" . @$getitemgrLister->docno . "</td>
                                    <td>" . $this->utilities->getecmShortText(@$getitemgrLister->docno) . "</td>
                                    <td>" . @$getitemListtret->comment . "</td>
                                    <td></td>
                                    <td>" . $this->employeedetails->getName(@$getitemListtret->associate) . "</td>
                                    <td>" . date('d-m-Y H:i:s', strtotime(@$getitemListtret->date)) . "</td>
                                    <td>" . @$acct . "</td>
                                    <td></td>
                                    <!--<td>" . date('d-m-Y H:i:s', strtotime(@$getitemListtret->date)) . "</td>-->
                                    <td>" .@$trdt . "</td>
                                    <td></td>
                                    <td></td>
                                </tr>";
                    $hn++;
                }
            }
            $linehistory .= "</table>";
        }
        $nav_tools['linehistory'] = $linehistory;

        $nav_tools['pcbitem'] = $pcbitem;
        $t2 = 1; //$tc1=1;
        $nav_tools['tab2'] = "";
        //$isimmediate=0;   
        $getitemList = $this->ecm_db_model->getitemlist($requestno, '2'); //to get all records under HOD  from db
        foreach ($getitemList as $itemList) {

            $activetypenew = str_replace("value='" . $itemList->bomdesigner . "'", "selected value='" . $itemList->bomdesigner . "'", $activetypenew);
            $bomactivetype = str_replace("value='" . $itemList->responsible . "'", "selected value='" . $itemList->responsible . "'", $bomactivetype);

            $dots1 = "";
            if (strlen($this->utilities->getecmShortText($itemList->docno)) > 19) {
                $dots1 = "....." .
                    "<div id='contenthisbom1" . $t2 . "' class='data-cuttrerbom1' >
                                     " . $this->utilities->getecmShortText($itemList->docno) . "
                                     </div>";
            }
            $dots2 = "";
            if (strlen($this->ecm_db_model->getSelectionValue($itemList->changedesc)) > 19) {
                $dots2 = "....." .
                    "<div id='contenthisbom2" . $t2 . "' class='data-cuttrerbom2'  >
                                     " . $this->ecm_db_model->getSelectionValue($itemList->changedesc) . "
                                     </div>";
            }
            $dots3 = "";
            if (strlen($itemList->details) > 19) {
                $dots3 = "....." .
                    "<div id='contenthisbom3" . $t2 . "' class='data-cuttrerbom3'  >
                                     " . $itemList->details . "
                                     </div>";
            }
            $dots4 = "";
            if (strlen($this->ecm_db_model->getSelectionValue($itemList->implementation)) > 19) {
                $dots4 = "....." .
                    "<div id='contenthisbom4" . $t2 . "' class='data-cuttrerbom4'  >
                                     " . $this->ecm_db_model->getSelectionValue($itemList->implementation) . "
                                     </div>";
            }

            $sts = "";
            if ($itemList->activites == '389') {
                $sts = $this->ecm_db_model->getSelectionValue($itemList->userstatus);
            }


            if (
                $itemList->implementation == '83' || $itemList->implementation == '84' || $itemList->implementation == '85' || $itemList->implementation == '379' ||
                $itemList->implementation == '678' || $itemList->implementation == '1694'
            ) {
                $isimmediate = 1;
            }

            $cmthdf = "hidden";
            if ($itemList->activites == '381' || $itemList->activites == '389') {
                $cmthdf = "";
            } //381 389

            $desginerfeedback = $this->ecm_db_model->getlinedata($itemList->itemno);
            foreach ($desginerfeedback as $ddlist)
                ; //print_r($desginerfeedback);

            $ecmatr = "";
            if (!empty($itemList->attachment)) {
                $ecmatr = "<a href='" . base_url() . "index.php/inbox/ecminbox/attachmentdwn/" . $itemList->attachment . "'>ECM</a>";
            }
            $document_cat = "";
            if ($this->ecm_db_model->getSelectionValue($itemList->cat_new)) {
                $document_cat = $this->ecm_db_model->getSelectionValue($itemList->cat_new);
            }

            $query_cat = $this->db->query("SELECT * FROM `ecr_v2_mcat` WHERE `type` = 1 AND `delete1` = 0");
            $result = $query_cat->result();
            $category_options = "";
            $added_categories = array(); // array to keep track of added categories

            foreach ($result as $row) {
                // check if the category has already been added
                if (!in_array($row->category, $added_categories)) {
                    $selected = "";
                    if ($document_cat == $row->category) {
                        $selected = "selected";
                    }
                    $category_options .= '<option value="' . $row->main . '" ' . $selected . '>' . $row->category . '</option>';
                    $added_categories[] = $row->category; // add the category to the array
                }
            }


            $nav_tools['tab2'] .= "<tr style='height:45px;'>
                                    <td><input type='checkbox'  id='lineitemupdatebom' name='lineitemupdatebom" . $t2 . "' />
            <br/><img src='" . base_url() . "public/images/onebit_31.png' class='cursor_pointer'  width='15' height='15' onclick='return typefadebomreview(" . $itemList->itemno . ",2);'/>
            <!--<img src='" . base_url() . "public/images/delete.png' class='cursor_pointer'  width='15' height='15' onclick='return typefadeoutbomreview(" . $itemList->itemno . ",2);'/>-->
                                     </td>
                                    <td> 
                                    <input type='hidden' id='litemno' name='litemno[]' value='" . $itemList->itemno . "' />
                                    <input type='hidden' id='itemnomain' name='itemnomain[]' value='" . $itemList->itemno . "' />
                                     " . $this->ecm_db_model->getSelectionValue($itemList->itemcategory) . "</td>
                                     <td>" . $itemList->docno . "</td>
                                     <td  onclick='return getHistorybom(" . $t2 . ",1)' onMouseLeave='return hidegetHistorybom(" . $t2 . ",1)' >" . $this->utilities->getecmShortText($itemList->docno) . "</td>
                                     <td>" . $this->utilities->getecmUOMText($itemList->docno) . "</td>
                                     <td>" . $this->ecm_db_model->getSelectionValue($itemList->revno) . "</td>
                                     <td  onclick='return getHistorybom(" . $t2 . ",2)' onMouseLeave='return hidegetHistorybom(" . $t2 . ",2)' >" . $this->ecm_db_model->getSelectionValue($itemList->changedesc) . "</td>
                                     <td  onclick='return getHistorybom(" . $t2 . ",3)' onMouseLeave='return hidegetHistorybom(" . $t2 . ",3)' >" . $itemList->details . "</td>
                                     <td  onclick='return getHistorybom(" . $t2 . ",4)' onMouseLeave='return hidegetHistorybom(" . $t2 . ",4)' >" . $this->ecm_db_model->getSelectionValue($itemList->implementation) . "</td>    
                                     <td>" . $this->ecm_db_model->getSelectionValue($itemList->cat_new) . "</td> 
                                     <td>" . @$ecmatr . "</td>
                                     <td><input type='hidden' id='itemno' name='itemno[]' value='" . $itemList->itemno . "' />
                                         <select style='width:90%;' id='bomresponsible" . $t2 . "' name='bomresponsible[]'  >" . $bomactivetype . "</select></td>
                                     <td><select style='width:90%;' class='' id='bomactivites' name='bomactivites[]' onchange='return disdn(this.value," . $t2 . "," . $itemList->bomdesigner . ");'  >" . $bomactivites . "</select><br/>
                                         <textarea id='bomlinecomments" . $t2 . "' name='bomlinecomments[]' style='width :105px; height:35px;' " . @$cmthdf . " />" . $itemList->linecomments . "</textarea></td>
                                     <!--<td></td>-->
                                     <td>" . $sts . "<br/><textarea id='rlinecomments' name='rlinecomments[]' readonly style='width :105px; height:35px;'/>" . $itemList->comment . "</textarea></td>    
                                     <input type='hidden' id='bom_cat_new' name='bom_cat_new[]' value='" . $itemList->cat_new . "' /></td>    
                                     <td><select style='width:90%;' id='bomdesigner" . $t2 . "' name='bomdesigner[]' disabled>" . $activetypenew . "</select></td>
                                     <td>" . $this->ecm_db_model->getSelectionValue(@$ddlist->userstatus) . "
                    <textarea id='rlinecomments' name='rlinecomments[]' readonly style='width :105px; height:35px;'/>" . @$ddlist->comment . "</textarea></td>    
                                     </tr>";
            $nav_tools['tab2'] .= "<tr ><td id='" . $itemList->itemno . "' colspan='14' hidden  style='border:none;'></td></tr>";

            $nav_tools['tab2'] .= "<tr style='background-color: #E6E6FA; font-weight: bold;'>
                                        <td></td>
                                        <td></td>
                                        <td>Code</td>
                                        <td>Description</td>
                                        <td>UOM</td>
                                        <td>Qty</td>
                                        <td>Add/Delete</td> 
                                        <td>Location</td>
                                        <td>Item Status</td>
                                        <td>Item Status</td>
                                        <td>-</td>
                                        <td>-</td>
                                        <td>-</td><td>-</td><td>-</td>
                                     
                                </tr>";
            $tc1 = 1;
            $getsubitemList = $this->ecm_db_model->getsubitemlist($itemList->itemno, 3);
            // echo $this->db->last_query();//to get all records under HOD  from db
            foreach ($getsubitemList as $subitemList) {

                $matcat = str_replace("value='" . $subitemList->matcat . "'", "selected value='" . $subitemList->matcat . "'", $matcat);
                $bomcat = str_replace("value='" . $subitemList->bomcat . "'", "selected value='" . $subitemList->bomcat . "'", $bomcat);

                $dots1 = "";
                if (strlen($this->utilities->getecmShortText($subitemList->docno)) > 19) {
                    $dots1 = "....." .
                        "<div id='contenthisbomsub1" . $tc1 . "' class='data-cuttrerbom1' >
                                     " . $this->utilities->getecmShortText($subitemList->docno) . "
                                     </div>";
                }
                $bomcatlist = "";
                if (
                    $subitemList->changedesc == '90' && ($itemList->implementation == '83' || $itemList->implementation == '84' || $itemList->implementation == '85'
                        || $itemList->implementation == '379' || $itemList->implementation == '678')
                ) {
                    $bomcatlist = "<input type='hidden' id='itemnobomchild' name='itemnobomchild[]' value='" . @$subitemList->itemno . "' />
                        <select style='width:90%;' required id='bomcat" . $t2 . $tc1 . "' name='bomcat[]' onchange='return changeval(" . $tc1 . "," . $t2 . ");'>" . $bomcat . "</select>";
                }


                $nav_tools['tab2'] .= "<tr style='background-color:#F0F8FF'>
                                     <td><img src='" . base_url() . "public/images/onebit_31.png' class='cursor_pointer'  width='15' height='15' onclick='return typefadebomreview(" . $subitemList->itemno . ",3);'/>
                                     <!--<img src='" . base_url() . "public/images/delete.png' class='cursor_pointer'  width='15' height='15' onclick='return typefadeoutbomreview(" . $subitemList->itemno . ",3);'/>--></td>
                                     </td><td>-</td>
                                      <td>
                                     <input class='ht_hy" . $t2 . "' type='hidden' id='itemnochild' name='itemnochild[]' value='" . $subitemList->itemno . "' />
                                     <input type='hidden' id='litemno' name='litemno[]' value='" . $subitemList->itemno . "' />
                                     " . $subitemList->docno . "</td>
                                     <td  onclick='return getHistorybomsub(" . $tc1 . ",1)' onMouseLeave='return hidegetHistorybomsub(" . $tc1 . ",1)' >
                                         " . substr($this->utilities->getecmShortText($subitemList->docno), 0, 19) . $dots1 . "</td>
                                     <td>" . $this->utilities->getecmUOMText($subitemList->docno) . "</td>
                                     <td>" . $subitemList->revno . "</td>
                                     <td >" . $this->ecm_db_model->getSelectionValue($subitemList->changedesc) . "</td>
                                     <td >$subitemList->details</td>
                                     <td><select style='width:90%;' id='matcat' name='matcat[]' >" . $matcat . "</select></td> 
                                     <td>" . $bomcatlist . "</td> 
                                     <td>-</td>
                                     <td>-</td> 
                                     <td>-</td><td>-</td>
                                     <td >-</td> 
                                     <!--<td>-</td>-->    
                                </tr>";
                $tc1++;
                $nav_tools['tab2'] .= "<tr><td id='" . $subitemList->itemno . "' colspan='15' hidden></td></tr>";
                

                $matcat = str_replace("selected", "", $matcat);
                $bomcat = str_replace("selected", "", $bomcat);
            }
            $t2++;

            $activetypenew = str_replace("selected", "", $activetypenew);
            $bomactivetype = str_replace("selected", "", $bomactivetype);
            $bomactivites = str_replace("selected", "", $bomactivites);


        }
// 910655-
$t2 = 1; //$tc1=1;
        $nav_tools['tab_bom'] = "";
        $isimmediate = 0;
        $getitemList = $this->ecm_db_model->getitemlist($requestno, '2'); //to get all records under HOD  from db
        foreach ($getitemList as $itemList) {
            $ecmatr = "";
            if (!empty($itemList->attachment)) {
                $ecmatr = "<a href='" . base_url() . "/index.php/inbox/ecminbox/attachmentdwn/" . $itemList->attachment . "'>ECM</a>";
            }

            $nav_tools['tab_bom'] .= "<tr style='height:45px;'>
                                    <td style='width:12%;'>" . $this->ecm_db_model->getSelectionValue($itemList->itemcategory) . "</td>
                                     <td style='width:12%;'>" . $itemList->docno . "</td>
                                     <td style='width:20%;'>" . $this->utilities->getecmShortText($itemList->docno) . "</td>
                                     <td style='width:6%;'>" . $this->ecm_db_model->getSelectionValue($itemList->revno) . "</td>
                                     <td style='width:15%;' >" . $this->ecm_db_model->getSelectionValue($itemList->changedesc) . "</td>
                                     <td style='width:17%;' >" . $itemList->details . "</td>
                                     <td style='width:18%;' >" . $this->ecm_db_model->getSelectionValue($itemList->implementation) . "</td>    
                                     <td style='width:16%;'>" . $this->ecm_db_model->getSelectionValue($itemList->cat_new) . "</td>
                                     <td>" . @$ecmatr . "</td> </tr>";


            $nav_tools['tab_bom'] .= "<tr style='background-color: #E6E6FA; font-weight: bold;'>
                                        <td></td>
                                        <td style='width:15px;'>Code</td>
                                        <td style='width:15px;'>Description</td>
                                        <td style='width:5px;'>Qty</td>
                                        <td style='width:15px;'>Add/Delete</td> 
                                        <td style='width:15px;'>Location</td><td>Item Status</td><td></td>
                                </tr>";
            $tc1 = 1;
            $getsubitemList = $this->ecm_db_model->getsubitemlist($itemList->itemno, '3'); //to get all records under HOD  from db
            foreach ($getsubitemList as $subitemList) {



                $nav_tools['tab_bom'] .= "<tr style='background-color:#F0F8FF'>
                                     <td></td>
                                     <td  style='width:12%;'>" . $subitemList->docno . "</td>
                                     <td  style='width:20%;'>
                                         " . $this->utilities->getecmShortText($subitemList->docno) . "</td>
                                     <td style='width:6%;'>$subitemList->revno</td>
                                     <td style='width:15%;'>" . $this->ecm_db_model->getSelectionValue($subitemList->changedesc) . "</td>
                                     <td style='width:17%;'>$subitemList->details</td>
                                     <td>" . $this->ecm_db_model->getSelectionValue($subitemList->bomcat) . "</td>
                                     
                                </tr>";
                $tc1++;
            }
            $t2++;
        }
        // $linehistorybom = "";
        // $getitemListtr = $this->ecm_db_model->getlinehistory($requestno);
        // if (!empty($getitemListtr)) {
        //     $linehistorybom .= "<table border='1' id='borderhide' class='ivoihide" . $itemList->itemno . "' cellspacing='0' 
        //                     style=' width : 100%; font-size: 12px;'>
        //                     <thead  style=' background-color: #E6E6FA; font-weight: bold;'>
        //                     <tr>
        //                                 <th>Sl No</th>
        //                                 <th>Activities</th>
        //                                 <th>Drg/Doc No3</th>
        //                                 <th>Description</th>
        //                                 <th>Comments</th>
        //                                 <th>Attachment</th>
        //                                 <th>Associate Name</th>
        //                                 <th>Date & Time</th>
        //                                 <th>Requestioner Comment</th>
        //                                 <th>Attachment</th>
        //                                 <!--<th>Date & Time</th>-->
        //                                 <th>Target No of Days</th>
        //                                 <th>No of Days Taken</th>
        //                                 <th>Reason for Delay</th>
        //                     </tr></thead>";
        //     $hn = 1;
        //     //$getitemList=$this->ecm_db_model->getendusersubitemlist($requestno,$itemList->itemno); //print_r($getitemList);
        //     foreach ($getitemListtr as $getitemListtret) {

        //         if ($getitemListtret->userstatus == 0 && !empty($getitemListtret->lineitemno)) {
        //             $getitemgrList = $this->ecm_db_model->getlinelist(@$getitemListtret->lineitemno, 2); //print_r($getitemgrList);
        //             foreach ($getitemgrList as $getitemgrLister)
        //                 ;
        //         } else {
        //             $getitemgrList = $this->ecm_db_model->getlinelist(@$getitemListtret->reviewid, 2); //print_r($getitemgrList);
        //             foreach ($getitemgrList as $getitemgrLister)
        //                 ;
        //         }

        //         if (!empty($getitemgrList)) {
        //             $acct = "";
        //             if ($getitemListtret->userstatus == '0') {
        //                 $acct = "";
        //             } elseif ($getitemListtret->status == '431') {
        //                 $acct = $this->ecm_db_model->getSelectionValue(@$getitemListtret->userstatus) . " - <b>" . @$getitemListtret->lineitemno . "</b>";
        //             } elseif ($getitemListtret->status == '433') {
        //                 $acct = "<b>" . @$getitemListtret->lineitemno . "</b>";
        //             }

        //             $trdt = "";
        //             if ((@$getitemListtret->status == '433' || @$getitemListtret->status == '431') && !empty($getitemListtret->userstatus)) {
        //                 $trdt = "2";
        //             }

        //             $linehistorybom .= "<tr>     <td>" . @$hn . "</td>
        //                                 <td>" . $this->ecm_db_model->getSelectionValue(@$getitemListtret->status) . "</td>
        //                                 <td>" . @$getitemgrLister->docno . "</td>
        //                                 <td>" . $this->utilities->getecmShortText(@$getitemgrLister->docno) . "</td>
        //                                 <td>" . @$getitemListtret->comment . "</td>
        //                                 <td></td>
        //                                 <td>" . $this->employeedetails->getName(@$getitemListtret->associate) . "</td>
        //                                 <td>" . date('d-m-Y H:i:s', strtotime(@$getitemListtret->date)) . "</td>
        //                                 <td>" . @$acct . "</td>
        //                                 <td></td>
        //                                 <!--<td>" . date('d-m-Y H:i:s', strtotime(@$getitemListtret->date)) . "</td>-->
        //                                 <td>" . @$trdt . "</td>
        //                                 <td></td>
        //                                 <td></td>
        //                 </tr>";
        //             $hn++;
        //         }
        //     }
        //     $linehistorybom .= "</table>";
        // }
        // $nav_tools['linehistorybom'] = $linehistorybom;

        $linehistorybomdesigner = "";
        $getitemListtr = $this->ecm_db_model->getbomlinehistory($requestno, '474,475');
        if (!empty($getitemListtr)) {
            $linehistorybomdesigner .= "<table border='1' id='borderhide' class='ivoihide" . $itemList->itemno . "' cellspacing='0' 
                            style=' width : 100%; font-size: 12px;'>
                            <thead  style=' background-color: #E6E6FA; font-weight: bold;'>
                            <tr>
                                        <th>Sl No</th>
                                        <th>Activities</th>
                                        <th>Drg/Doc No</th>
                                        <th>Description</th>
                                        <th>Associate Name</th>
                                        <th>Date & Time</th>
                                        <th>Requestioner Comment</th>
                                        <th>Remarks</th>
                                        <th>Target No of Days</th>
                                        <th>No of Days Taken</th>
                                        <th>Reason for Delay</th>
                            </tr></thead>";
            $hn = 1;
            //$getitemList=$this->ecm_db_model->getendusersubitemlist($requestno,$itemList->itemno); //print_r($getitemList);
            foreach ($getitemListtr as $getitemListtret) {

                if (!empty($getitemListtret->lineitemno)) {
                    $getitemgrList = $this->ecm_db_model->getlinelist(@$getitemListtret->lineitemno, 2); //print_r($getitemgrList);
                    foreach ($getitemgrList as $getitemgrLister)
                        ;
                }

                $trofdays = $this->ecm_db_model->gettargetdisplay(@$getitemListtret->requestno, @$getitemListtret->repeatid, 474); foreach ($trofdays as $trofdayslist)
                    ;
                $noofdays = $this->ecm_db_model->getnoofcompleteddays(date('Y-m-d', strtotime(@$trofdayslist->date)), date('Y-m-d', strtotime(@$getitemListtret->date)));

                $linehistorybomdesigner .= "<tr>     <td>" . @$hn . "</td>
                                        <td>BOM Designer Confirmation</td>
                                        <td>" . @$getitemgrLister->docno . "</td>
                                        <td>" . $this->utilities->getecmShortText(@$getitemgrLister->docno) . "</td>
                                        <td>" . $this->employeedetails->getName(@$getitemListtret->associate) . "</td>
                                        <td>" . date('d-m-Y H:i:s', strtotime(@$getitemListtret->date)) . "</td>
                                        <td>" . @$getitemListtret->comment . "</td>
                                        <td>" . $this->ecm_db_model->getSelectionValue(@$getitemListtret->userstatus) . "</td>
                                        <td>2</td>
                                        <td>" . @$noofdays . "</td>
                                        <td>" . @$getitemListtret->rfd . "</td>
                        </tr>";
                $hn++;
            }
        }
        $linehistorybomdesigner .= "</table>";

        $nav_tools['linehistorybomdesigner'] = $linehistorybomdesigner;
            $t2 = 1; //$tc1=1;
        $nav_tools['tab_bom'] = "";
        $isimmediate = 0;
        $getitemList = $this->ecm_db_model->getitemlist($requestno, '2'); //to get all records under HOD  from db
        foreach ($getitemList as $itemList) {
            $ecmatr = "";
            if (!empty($itemList->attachment)) {
                $ecmatr = "<a href='" . base_url() . "/index.php/inbox/ecminbox/attachmentdwn/" . $itemList->attachment . "'>ECM</a>";
            }

            $nav_tools['tab_bom'] .= "<tr style='height:45px;'>
                                    <td style='width:12%;'>" . $this->ecm_db_model->getSelectionValue($itemList->itemcategory) . "</td>
                                     <td style='width:12%;'>" . $itemList->docno . "</td>
                                     <td style='width:20%;'>" . $this->utilities->getecmShortText($itemList->docno) . "</td>
                                     <td style='width:6%;'>" . $this->ecm_db_model->getSelectionValue($itemList->revno) . "</td>
                                     <td style='width:15%;' >" . $this->ecm_db_model->getSelectionValue($itemList->changedesc) . "</td>
                                     <td style='width:17%;' >" . $itemList->details . "</td>
                                     <td style='width:18%;' >" . $this->ecm_db_model->getSelectionValue($itemList->implementation) . "</td>    
                                     <td style='width:16%;'>" . $this->ecm_db_model->getSelectionValue($itemList->cat_new) . "</td>
                                     <td>" . @$ecmatr . "</td> </tr>";


            $nav_tools['tab_bom'] .= "<tr style='background-color: #E6E6FA; font-weight: bold;'>
                                        <td></td>
                                        <td style='width:15px;'>Code</td>
                                        <td style='width:15px;'>Description</td>
                                        <td style='width:5px;'>Qty</td>
                                        <td style='width:15px;'>Add/Delete</td> 
                                        <td style='width:15px;'>Location</td><td>Item Status</td><td></td>
                                </tr>";
            $tc1 = 1;
            $getsubitemList = $this->ecm_db_model->getsubitemlist($itemList->itemno, '3'); //to get all records under HOD  from db
            foreach ($getsubitemList as $subitemList) {



                $nav_tools['tab_bom'] .= "<tr style='background-color:#F0F8FF'>
                                     <td></td>
                                     <td  style='width:12%;'>" . $subitemList->docno . "</td>
                                     <td  style='width:20%;'>
                                         " . $this->utilities->getecmShortText($subitemList->docno) . "</td>
                                     <td style='width:6%;'>$subitemList->revno</td>
                                     <td style='width:15%;'>" . $this->ecm_db_model->getSelectionValue($subitemList->changedesc) . "</td>
                                     <td style='width:17%;'>$subitemList->details</td>
                                     <td>" . $this->ecm_db_model->getSelectionValue($subitemList->bomcat) . "</td>
                                     
                                </tr>";
                $tc1++;


            }
            $t2++;
        }
        
        

        $nav_tools['tab3'] = "";
        $projectassigned = $activetype;
        $getitemList = $this->ecm_db_model->getitemlist($requestno, '4'); //to get all records under HOD  from db
        foreach ($getitemList as $itemList) {
            $arraypfr = array();
            //$projectassigned=str_replace("value='".$itemList->header."'","selected value='".$itemList->header."'",$projectassigned); 
            $bert = explode(',', $itemList->header);
            for ($qe = 0; $qe < count($bert); $qe++) {
                $projectassigned = str_replace("value='" . trim($bert[$qe]) . "'", "selected value='" . trim($bert[$qe]) . "'", $projectassigned);
                array_push($arraypfr, $this->employeedetails->getName(trim($bert[$qe])));
            }

            $nav_tools['tab3'] .= "<tr>
                                      <td>" . $this->ecm_db_model->getprojectnamenew($itemList->itemcategory) . "</td>
                                     <td>" . $this->ecm_db_model->getprojectnamenew($itemList->revno) . "</td>
                                     <td style='width:55px;'>" . join(',', @$arraypfr) . "</td>
                                     <td><input type='hidden' id='proj_itemno' name='proj_itemno[]' value='" . $itemList->itemno . "' />
                    <select id='assignededit' style='width:400px' name='assignededit" . $itemList->itemno . "[]' selected multiple required>" . $projectassigned . "</select></td>
                                 </tr>";
            $projectassigned = str_replace("selected", "", $projectassigned);

        }
        $nav_tools['pjtab'] = "";
        $pjtabre = 0;
        $getitemList = $this->ecm_db_model->gethistoryplanning('1481', $requestno); //print_r($getitemList); //to get all records under HOD  from db
        foreach ($getitemList as $itemList) {

            $arraypfrtr = array();
            $berttr = explode(',', @$itemList->comment);
            //print_r($berttr);
            for ($qe = 0; $qe < count($berttr); $qe++) {
                array_push($arraypfrtr, $this->employeedetails->getName(trim(@$berttr[$qe])));
            }
            if (@$itemList->repeatid == 1) {
                $previouse = $itemList->repeatid;
                $nds = $this->ecm_db_model->getnoofcompleteddays(date('Y-m-d', strtotime($list->date)), date('Y-m-d', strtotime(@$itemList->date)));
            } elseif (@$pjtabre != '0' && $previouse != $itemList->repeatid) {
                $previouse = $itemList->repeatid;
                $nds = $this->ecm_db_model->getnoofcompleteddays(date('Y-m-d', strtotime($getitemList[$pjtabre - 1]->date)), date('Y-m-d', strtotime(@$itemList->date)));
            }
            $nav_tools['pjtab'] .= "<tr><td>" . (@$pjtabre + 1) . "</td>
                                     <td>" . $this->ecm_db_model->getprojectnamenew($itemList->reviewid) . "</td>
                                     <td>" . $this->ecm_db_model->getprojectnamenew($itemList->lineitemno) . "</td>
                                     <td style='width:55px;'>" . join(',', array_filter(@$arraypfrtr)) . "</td>
                                     <td>" . date('d-m-Y H:i:s', strtotime(@$itemList->date)) . "</td>
                                     <td>" . @$nds . "</td>
                                     <td>" . $this->employeedetails->getName($itemList->associate) . "</td>
                               </tr>";
            $pjtabre++;
        }
// 910655- 30/9/25
$t2 = 1; //$tc1=1;
        $nav_tools['tab_bom'] = "";
        $isimmediate = 0;
        $getitemList = $this->ecm_db_model->getitemlist($requestno, '2'); //to get all records under HOD  from db
        foreach ($getitemList as $itemList) {
            $ecmatr = "";
            if (!empty($itemList->attachment)) {
                $ecmatr = "<a href='" . base_url() . "/index.php/inbox/ecminbox/attachmentdwn/" . $itemList->attachment . "'>ECM</a>";
            }

            $nav_tools['tab_bom'] .= "<tr style='height:45px;'>
                                    <td style='width:12%;'>" . $this->ecm_db_model->getSelectionValue($itemList->itemcategory) . "</td>
                                     <td style='width:12%;'>" . $itemList->docno . "</td>
                                     <td style='width:20%;'>" . $this->utilities->getecmShortText($itemList->docno) . "</td>
                                     <td style='width:6%;'>" . $this->ecm_db_model->getSelectionValue($itemList->revno) . "</td>
                                     <td style='width:15%;' >" . $this->ecm_db_model->getSelectionValue($itemList->changedesc) . "</td>
                                     <td style='width:17%;' >" . $itemList->details . "</td>
                                     <td style='width:18%;' >" . $this->ecm_db_model->getSelectionValue($itemList->implementation) . "</td>    
                                     <td style='width:16%;'>" . $this->ecm_db_model->getSelectionValue($itemList->cat_new) . "</td>
                                     <td>" . @$ecmatr . "</td> </tr>";


            $nav_tools['tab_bom'] .= "<tr style='background-color: #E6E6FA; font-weight: bold;'>
                                        <td></td>
                                        <td style='width:15px;'>Code</td>
                                        <td style='width:15px;'>Description</td>
                                        <td style='width:5px;'>Qty</td>
                                        <td style='width:15px;'>Add/Delete</td> 
                                        <td style='width:15px;'>Location</td><td>Item Status</td><td></td>
                                </tr>";
            $tc1 = 1;
            $getsubitemList = $this->ecm_db_model->getsubitemlist($itemList->itemno, '3'); //to get all records under HOD  from db
            foreach ($getsubitemList as $subitemList) {



                $nav_tools['tab_bom'] .= "<tr style='background-color:#F0F8FF'>
                                     <td></td>
                                     <td  style='width:12%;'>" . $subitemList->docno . "</td>
                                     <td  style='width:20%;'>
                                         " . $this->utilities->getecmShortText($subitemList->docno) . "</td>
                                     <td style='width:6%;'>$subitemList->revno</td>
                                     <td style='width:15%;'>" . $this->ecm_db_model->getSelectionValue($subitemList->changedesc) . "</td>
                                     <td style='width:17%;'>$subitemList->details</td>
                                     <td>" . $this->ecm_db_model->getSelectionValue($subitemList->bomcat) . "</td>
                                     
                                </tr>";
                $tc1++;


            }
            $t2++;




        }
        
        // 910655--30/9/25

        $nav_tools['tab4'] = "";
        $getitemList = $this->ecm_db_model->getitemlist($requestno, '5'); //to get all records under HOD  from db
        foreach ($getitemList as $itemList) {
            $nav_tools['tab4'] .= "<tr>
                                     <td><a href='" . base_url() . "index.php/inbox/ecminbox/attachmentdwn/" . $itemList->docno . "'>" . $itemList->details . "</a></td>
                                 </tr>";
        }
        $nav_tools['tab5'] = "";
        $getitemList = $this->ecm_db_model->getitemlist($requestno, '6'); //to get all records under HOD  from db
        foreach ($getitemList as $itemList) {
            $nav_tools['tab5'] .= "<tr>
                                     <td>" . $itemList->itemcategory . "</td>   
                                     <td>" . $this->employeedetails->getName($itemList->itemcategory) . "</td>
                                     <td>" . $this->employeedetails->getDept($itemList->itemcategory) . "</td>
                                     <td>" . $this->employeedetails->getDesignation($itemList->itemcategory) . "</td>    
                                 </tr>";
        }
      
        $nav_tools['tab489'] = "";
        $t489 = 1;
        $getitemList = $this->ecm_db_model->getitemlist($requestno, '489'); //to get all records under HOD  from db
        foreach ($getitemList as $itemList) {



            $nav_tools['tab489'] .= "<tr style='height:45px;'>
                                     <td style='width:12%;'>" . $t489 . "</td>
                                     <td style='width:12%;'>" . $this->employeedetails->getDept($itemList->header) . "</td>
                                     <td style='width:12%;'>" . $this->ecm_db_model->getSelectionValue($itemList->f6) . "</td>
                                     <td style='width:12%;'>" . $itemList->details . "</td>
                                     <td style='width:12%;'>" . $itemList->comment . "</td>
                                     <td style='width:12%;'><a href='" . base_url() . "index.php/inbox/ecminbox/attachmentdwn/" . $itemList->docno . "'>" . $itemList->linecomments . "</a></td>    
                                     <td style='width:12%;'>" . $this->employeedetails->getName($itemList->header) . "</td>
                                     <td style='width:12%;'>" . date('d-m-Y H:i:s', strtotime($itemList->timestamp)) . "</td>
                                     </tr>";
            $t489++;


        }
       
        $nav_tools['tab512'] = "";
        $t512 = 1;
        $getitemList = $this->ecm_db_model->getitemlist($requestno, '512'); //to get all records under HOD  from db
        foreach ($getitemList as $itemList) {



            $nav_tools['tab512'] .= "<tr style='height:45px;'>
                                     <td style='width:12%;'>" . $t512 . "</td>
                                     <td style='width:12%;'>" . $this->employeedetails->getDept($itemList->header) . "</td>
                                     <td style='width:12%;'>" . $this->ecm_db_model->getSelectionValue($itemList->f6) . "</td>    
                                     <td style='width:12%;'>" . $itemList->details . "</td>
                                     <td style='width:12%;'>" . $itemList->comment . "</td>
                                     <td style='width:12%;'><a href='" . base_url() . "index.php/inbox/ecminbox/attachmentdwn/" . $itemList->docno . "'>" . $itemList->linecomments . "</a></td>    
                                     <td style='width:12%;'>" . $this->employeedetails->getName($itemList->header) . "</td>
                                     <td style='width:12%;'>" . date('d-m-Y H:i:s', strtotime($itemList->timestamp)) . "</td>
                                     </tr>";
            $t512++;


        }
        $nav_tools['tab513'] = "";
        $t513 = 1;
        $getitemList = $this->ecm_db_model->getitemlist($requestno, '513'); //to get all records under HOD  from db
        foreach ($getitemList as $itemList) {



            $nav_tools['tab513'] .= "<tr style='height:45px;'>
                                     <td style='width:12%;'>" . $t513 . "</td>
                                     <td style='width:12%;'>" . $this->employeedetails->getDept($itemList->header) . "</td>
                                     <td style='width:12%;'>" . $itemList->details . "</td>
                                     <td style='width:12%;'>" . $itemList->comment . "</td>
                                     <td style='width:12%;'><a href='" . base_url() . "index.php/inbox/ecminbox/attachmentdwn/" . $itemList->docno . "'>" . $itemList->linecomments . "</a></td>    
                                     </tr>";
            $t513++;


        }

        $nav_tools['tab514'] = "";
        $t514 = 1;
        $getitemList = $this->ecm_db_model->getitemlist($requestno, '514'); //to get all records under HOD  from db
        foreach ($getitemList as $itemList) {



            $nav_tools['tab514'] .= "<tr style='height:45px;'>
                                     <td style='width:12%;'>" . $t514 . "</td>
                                     <td style='width:12%;'>" . $this->employeedetails->getDept($itemList->header) . "</td>
                                     <td style='width:12%;'>" . $itemList->details . "</td>
                                     <td style='width:12%;'>" . $itemList->comment . "</td>
                                     <td style='width:12%;'><a href='" . base_url() . "index.php/inbox/ecminbox/attachmentdwn/" . $itemList->docno . "'>" . $itemList->linecomments . "</a></td>    
                                     </tr>";
            $t514++;


        }
        $nav_tools['reviewtab'] = "";
        $t492 = 1;
        $getitemList = $this->ecm_db_model->getinitemlist4($requestno, '489,490,491,488,512,513,514'); //to get all records under HOD  from db
        foreach ($getitemList as $itemList) {

            //$reviewcomite=str_replace("value='".$itemList->f1."'","selected value='".$itemList->f1."'",$reviewcomite); 
            //$reviewcomite1=str_replace("value='".$itemList->f2."'","selected value='".$itemList->f2."'",$reviewcomite1); 
            //$reviewcomite2=str_replace("value='".$itemList->f3."'","selected value='".$itemList->f3."'",$reviewcomite2); 
            //$reviewcomite3=str_replace("value='".$itemList->f4."'","selected value='".$itemList->f4."'",$reviewcomite3); 
            $docno = explode('|', $itemList->docno);
            $attachment = "";
            if (!empty($itemList->attachment)) {
                $attachment = "<a href='" . base_url() . "index.php/inbox/ecminbox/attachmentdwn/" . $itemList->attachment . "'>Attachment</a>";
            }
            $nav_tools['reviewtab'] .= "<tr style='height:45px;'>
                                     <td style='width:12%;'><input type='hidden' id='ecaditemno' name='ecaditemno[]' value='" . $itemList->itemno . "' />" . $t492 . "</td>
                                     <td style='width:12%;'>" . $this->employeedetails->getDept($itemList->header) . "</td>
                                     <td style='width:12%;'>" . $this->ecm_db_model->getSelectionValue($itemList->type) . "</td>
                                     <td style='width:12%;'>" . $this->ecm_db_model->getSelectionValue($itemList->f6) . "</td>
                                     <td style='width:12%;'>" . $itemList->details . "</td>
                                     <td style='width:12%;'>" . $itemList->comment . "</td>
                                     <td style='width:12%;'>" . $attachment . "</td>    
                                     <td><select id='reviewcomite' name='reviewcomite[]'  onchange='return getReasonBoxaccept(this.value,$t492,1);' class='ecadread' >" . $reviewcomite . "</select><br/>
                                         <textarea style='width :105px; height:35px;' id='ecad_comment1" . $t492 . "'  name='ecad_comment1[]' hidden></textarea></td>
                                     <td><select id='reviewcomite1' name='reviewcomite1[]'  onchange='return getReasonBoxaccept(this.value,$t492,2);' class='ecadreaddesigner' >" . $reviewcomite1 . "</select><br/>
                                         <textarea style='width :105px; height:35px;' id='ecad_comment2" . $t492 . "'  name='ecad_comment2[]' hidden></textarea></td>
                                     <td><select id='reviewcomite2' name='reviewcomite2[]'  onchange='return getReasonBoxaccept(this.value,$t492,3);' class='ecadread' >" . $reviewcomite2 . "</select><br/>
                                         <textarea style='width :105px; height:35px;' id='ecad_comment3" . $t492 . "'  name='ecad_comment3[]' hidden></textarea></td>
                                     <td><select id='reviewcomite3' name='reviewcomite3[]'  onchange='return getReasonBoxaccept(this.value,$t492,4);' class='ecadread'>" . $reviewcomite3 . "</select><br/>
                                        <textarea style='width :105px; height:35px;' id='ecad_comment4" . $t492 . "'  name='ecad_comment4[]' ></textarea></td>       </tr>";
            $t492++;

            //$reviewcomite=str_replace("selected","",$reviewcomite);
            //$reviewcomite1=str_replace("selected","",$reviewcomite1);
            //$reviewcomite2=str_replace("selected","",$reviewcomite2);
            //$reviewcomite3=str_replace("selected","",$reviewcomite3);

        }
        //$reviewcomite Procurement Block Status
        $procurement_block = "<option value=''>--SELECT--</option>";
        $procurement_block1 = $this->ecm_db_model->category(509);
        foreach ($procurement_block1 as $i) {
            $procurement_block .= "<option value='" . $i->main . "'  >" . $i->category . "</option>";

        }

        $nav_tools['tab493'] = "";
        $t493 = 1;
        $wq = 0;
        $getitemList = $this->ecm_db_model->getitemlist($requestno, '493'); //to get all records under HOD  from db
        foreach ($getitemList as $itemList) {

            if (empty($itemList->implementation)) {
                $wq = 1;

                $nav_tools['tab493'] .= "<tr style='height:45px;'>
                                     <td style='width:12%;'>" . $t493 . "<input type='hidden' id='procurementno' name='procurementno[]' value='" . $itemList->itemno . "' /></td>
                                     <td style='width:12%;'>" . $itemList->docno . "</td>
                                     <td style='width:12%;'>" . $this->ecm_db_model->getSelectionValue($itemList->revno) . "</td>
                                     <td style='width:12%;'>" . $itemList->details . "</td>
                                     <td><select id='procurement_block' name='procurement_block[]' onchange='return getReasonBox(this.value);'>" . $procurement_block . "</select></td>
                                     <td><textarea style='width :105px; height:35px;' id='procurement_comment' class='' name='procurement_comment[]' ></textarea></td>
                                     </tr>";
                $t493++;
            } else {
                $nav_tools['tab493'] .= "<tr style='height:45px;'>
                                     <td style='width:12%;'>" . $t493 . "</td>
                                     <td style='width:12%;'>" . $itemList->docno . "</td>
                                     <td style='width:12%;'>" . $this->employeedetails->getName($itemList->header) . "</td>    
                                    <td style='width:12%;'>" . date('d-m-Y', strtotime($itemList->timestamp)) . "</td>
                                    <td style='width:12%;'>" . $this->ecm_db_model->getSelectionValue($itemList->revno) . "</td>
                                     <td style='width:12%;'>" . $itemList->details . "</td>
                                     <td style='width:12%;'>" . $this->employeedetails->getName($itemList->changedesc) . "</td>    
                                    <td style='width:12%;'>" . date('d-m-Y', strtotime($itemList->f14)) . "</td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td style='width:12%;'>" . $this->ecm_db_model->getSelectionValue($itemList->implementation) . "</td>
                                     <td style='width:12%;'>" . $itemList->attachment . "</td>
                                    <td style='width:12%;'>" . $this->employeedetails->getName($itemList->referanceno) . "</td>    
                                    <td style='width:12%;'>" . date('d-m-Y', strtotime($itemList->ivdate)) . "</td>
                                    
                                     </tr>";
                $t493++;
            }

        }
        $nav_tools['wq'] = $wq;

        $nav_tools['tab488'] = "";
        $t488 = 1;
        $getitemList = $this->ecm_db_model->getitemlist($requestno, '488'); //to get all records under HOD  from db
        foreach ($getitemList as $itemList) {



            $nav_tools['tab488'] .= "<tr style='height:45px;'>
                                     <td style='width:12%;'>" . $t488 . "</td>
                                     <td style='width:12%;'>" . $this->employeedetails->getName($itemList->header) . "</td>
                                     <td style='width:12%;'>" . $this->employeedetails->getDept($itemList->header) . "</td>
                                     <td style='width:12%;'>" . date('d-m-Y', strtotime($itemList->timestamp)) . "</td>    
                                     <td style='width:12%;'>" . $this->ecm_db_model->getSelectionValue($itemList->type) . "</td>
                                     <td style='width:12%;'>" . $itemList->details . "</td>
                                     <td style='width:12%;'>" . $itemList->comment . "</td>
                                     <td style='width:12%;'><a href='" . base_url() . "index.php/inbox/ecminbox/attachmentdwn/" . $itemList->docno . "'>" . $itemList->linecomments . "</a></td>    
                                     <td>2</td><td></td><td></td></tr>";
            $t488++;


        }


        $inviewofdocstatus = "<option value=''>--SELECT--</option>";
        $inviewofdocstatus1 = $this->ecm_db_model->category(515);
        foreach ($inviewofdocstatus1 as $i) {
            //$seleds="";if(@$ecadreviewn->reviewoutcome==$i->main){ $seleds="selected"; }
            $inviewofdocstatus .= "<option value='" . $i->main . "' >" . $i->category . "</option>";
        }
        $datesele = "<option value=''>--SELECT--</option>";
        $datesele1 = $this->ecm_db_model->category(521);
        foreach ($datesele1 as $i) {
            //$seleds="";if(@$ecadreviewn->reviewoutcome==$i->main){ $seleds="selected"; }
            $datesele .= "<option value='" . $i->main . "' >" . $i->category . "</option>";
        }

        $yesno1 = "<option value=''>--SELECT--</option>";
        $yesno1list = $this->ecm_db_model->category(4);
        foreach ($yesno1list as $i) {
            //$seleds="";if(@$ecadreviewn->reviewoutcome==$i->main){ $seleds="selected"; }
            $yesno1 .= "<option value='" . $i->main . "' >" . $i->category . "</option>";
        }
        //$nav_tools['inviewofdocstatus']=$inviewofdocstatus;

        $tdoc = 1;
        $nav_tools['tab_docs'] = "";
        $getitemList = $this->ecm_db_model->getinitemlist9($requestno, '1,2');
        // echo $this->db->last_query(); //to get all records under HOD  from db
        foreach ($getitemList as $itemList) {

            $activetype = str_replace("value='" . $itemList->responsible . "'", "selected value='" . $itemList->responsible . "'", $activetype);
            $activites = str_replace("value='" . $itemList->activites . "'", "selected value='" . $itemList->activites . "'", $activites);



            $sts = "";
            if ($itemList->activites == '389') {
                $sts = $this->ecm_db_model->getSelectionValue($itemList->userstatus);
            }

        //   910655  
        @$listname = $this->ecm_db_model->getindividualitemlist($itemList->itemno );
        foreach (@$listname as  $listli)
            ;
            $activetypeecad = "<option value='' >--SELECT--</option>";
            $activetypeecad1 = $this->ecm_db_model->category(515); 
            foreach ($activetypeecad1 as $i) {
            $seleds = "";
            if (@$listli->ivstatus == $i->main) {
                $seleds = "selected";
            }
            $activetypeecad .= "<option value='" . $i->main . "' " . $seleds . " >" . $i->category . "</option>";
        }
        $val1='';   $disab_all = "disabled";
    // 910655

            //name='lineitemupdatedoc".$tdoc."' 
            $nav_tools['tab_docs'] .= "<tr style='height:45px;'>
                                     <td><input type='hidden'  id='lineitemupdatedoc' name='lineitemupdatedoc[]' />
                                        <select class=''  onchange='return enabledate1(this.value,$itemList->itemno);' $disab_all>" . $activetypeecad . "</select><br/>
                        $val1
                                        </td>
                                     <td style='width:12%;'>" . $this->ecm_db_model->getSelectionValue($itemList->header) . "</td>
                                     <td style='width:12%;'>" . $this->ecm_db_model->getSelectionValue($itemList->itemcategory) . "</td>
                                     <td style='width:12%;'>" . $itemList->docno . "</td>
                                     <td onclick='return getHistory(" . $t1 . ",1)' onMouseLeave='return hidegetHistory(" . $t1 . ",1)'  style='style='width:20%;'>
                                     " . $this->utilities->getecmShortText($itemList->docno) . "
                                     </td>
                                     <td style='width:6%;'>" . $this->ecm_db_model->getSelectionValue($itemList->revno) . "</td>
                                     <td onclick='return getHistory(" . $t1 . ",2)' onMouseLeave='return hidegetHistory(" . $t1 . ",2)' style='width:16%;'>
                                         " . $this->ecm_db_model->getSelectionValue($itemList->changedesc) . "
                                     </td>
                                     <td onclick='return getHistory(" . $t1 . ",3)' onMouseLeave='return hidegetHistory(" . $t1 . ",3)' style='width:16%;'>
                                         " . $itemList->details . "
                                     </td>
                                     <td style='width:15%;'>" . $this->ecm_db_model->getSelectionValue($itemList->cat_new) . "</td>
                                     <td onclick='return getHistory(" . $t1 . ",4)' onMouseLeave='return hidegetHistory(" . $t1 . ",4)' style='width:16%;'>
                                         " . $this->ecm_db_model->getSelectionValue($itemList->implementation) . "
                                     
                                     </td>
                                     
                                     <td>" . $this->employeedetails->getName($itemList->responsible) . "</td>    
                                    
                                </tr>";
            $tdoc++;
            $nav_tools['tab_docs'] .= "<tr><td id='doc" . $itemList->itemno . "' colspan='10' hidden></td></tr>";
            $t1++;
            $activetype = str_replace("selected", "", $activetype);
            $activites = str_replace("selected", "", $activites);
        }

        $yn = "<option value=''>--SELECT--</option>";
        $yn1 = $this->ecm_db_model->category(572);
        foreach ($yn1 as $i) {
            //$seleds="";if(@$ecadreviewn->reviewoutcome==$i->main){ $seleds="selected"; }
            $yn .= "<option value='" . $i->main . "' >" . $i->category . "</option>";
        }

        $t492 = 1;
        /*$nav_tools['ecadreviewtab']="";
       
        $getitemList=$this->ecm_db_model->getinitemlist($requestno,'489,490,491,488,512,513,514,552,561,562'); //print_r($getitemList);
        foreach($getitemList as $itemList){
          $subtable=""; 
           $getnewList=$this->ecm_db_model->getlineitemlistcmt($requestno,'571',$itemList->itemno,$itemList->implementation);
           $subtable.="<table  border='1'  cellspacing='5' style='width:100%;border-spacing: 0px; font-size: 12px;'>";
           foreach($getnewList as $getnewListli){  
                  $subtable.="<tr><td>".$this->employeedetails->getName($getnewListli->header)."</td><td>".$this->ecm_db_model->getSelectionValue($getnewListli->itemcategory)."</td><td>".$getnewListli->comment."</td></tr>";  
           }
           $subtable.="</table>";
          $yn=str_replace("value='".$itemList->changedesc."'","selected value='".$itemList->changedesc."'",$yn);
                              
           
          $nav_tools['ecadreviewtab'].="<tr style='height:45px;'>
                                   <td style='width:12%;'><input type='hidden' id='ecadfinalitemno' name='ecadfinalitemno[]' value='".$itemList->itemno."' />".$t492."</td>
                                   <td style='width:12%;'>".$this->employeedetails->getDept($itemList->header)."</td>
                                   <td style='width:12%;'>".$this->ecm_db_model->getSelectionValue($itemList->type)."</td>
                                   <td style='width:12%;'>".$itemList->details."</td>
                                   <td style='width:12%;'>".$itemList->comment."</td>
                                   <td style='width:12%;'><a href='".base_url()."index.php/inbox/ecminbox/attachmentdwn/".$itemList->attachment."'>Attachment</a></td>    
                                   <td>".$this->ecm_db_model->getSelectionValue($itemList->revno)."</td>
                                   <td>".$subtable."</td>
                                   <td><select id='ynreviewms' name='ynreviewms[]'>".$yn."</select><br/>
                                       <textarea style='width :105px; height:35px;' id='ynreview_comment' class='' name='ynreview_comment[]' >".@$itemList->linecomments."</textarea></td>
                                   </tr>"; $t492++;
                                   $yn=str_replace("selected","",$yn);    
          
         } */

        $nav_tools['ecadreviewtabcopy'] = "";
        $t492ne = 1;
        $getitemList = $this->ecm_db_model->getinitemlist5($requestno, '489,490,491,488,512,513,514,552,561,562'); //print_r($getitemList);
        foreach ($getitemList as $itemList) {


            $attachment = "";
            if (!empty($itemList->attachment)) {
                $attachment = "<a href='" . base_url() . "index.php/inbox/ecminbox/attachmentdwn/" . $itemList->attachment . "'>Attachment</a>";
            }
            $docno = explode('|', $itemList->docno);
            $nav_tools['ecadreviewtabcopy'] .= "<tr style='height:45px;'>
                                     <td style='width:12%;'><input type='hidden' id='ecadcopyitemno' name='ecadcopyitemno[]' value='" . $itemList->itemno . "' />" . $t492ne . "</td>
                                     <td style='width:12%;'>" . $this->employeedetails->getDept($itemList->header) . "</td>
                                     <td style='width:12%;'>" . $this->ecm_db_model->getSelectionValue($itemList->rtype) . "</td>
                                     <td style='width:12%;'>" . $this->ecm_db_model->getSelectionValue($itemList->f6) . "</td>
                                     <td style='width:12%;'>" . $itemList->details . "</td>
                                     <td style='width:12%;'>" . $itemList->comment . "</td>
                                     <td style='width:12%;'>" . $attachment . "</td>
                                     <td style='width:12%;'>ACCEPT<br/>" . @$docno[3] . "</td>    
                                     
                                     </tr>";
            $t492ne++;


        }


        $nav_tools['ecadreviewtabcopynew'] = "";
        $rcomittee = explode(',', @$itemList->rcomittee);
        $newarr = array();
        for ($v = 0; $v < count($rcomittee); $v++) {
            array_push($newarr, $this->ecm_db_model->getSelectiontypeValue($rcomittee[$v]));
        }
        //$ecaddata=date('d-m-Y',strtotime(@$ecadreviewn->date));
        $reviewoutcome = $this->ecm_db_model->getSelectionValue(@$itemList->reviewoutcome);
        $overreviewpoints = @$itemList->overreviewpoints;
        $reviewoutcomesub = @$itemList->reviewoutcomesub;
        $checkpoints = "-";
        if (!empty($itemList->checkpoints)) {
            $checkpoints = "<a href='" . base_url() . "index.php/inbox/ecminbox/attachmentdwn/" . @$itemList->checkpoints . "'>
                      Attachment</a>";
        }

        $docecad = "";
        $noofdays = $this->ecm_db_model->getnoofcompleteddays(date('Y-m-d', strtotime(@$itemList->timestamp)), date('Y-m-d'));
        $noofdayscount = $this->ecm_db_model->enabledcategory(1499);
        if (@$noofdays > @$noofdayscount) {
            $docecad .= "Reason For Delay 
                                      <textarea  id='rfdecad' name='rfdecad' style='width :105px; height:35px;' ></textarea>";
        }


        $nav_tools['ecadreviewtabcopynew'] .= "<table    cellspacing='5' style=' width : 100%;   border-spacing: 0px; font-size: 12px;'><tr>
                                <td>Date</td>
                                <td>" . date('d-m-Y', strtotime(@$itemList->date)) . "</td>
                                <td>Review Comittee</td>
                                <td>" . @implode(',', $newarr) . "</td>
                                <td>Final Review Out Come</td>
                                <td>" . $this->ecm_db_model->getSelectionValue(@$itemList->reviewoutcome) . "</td>
                            </tr>
                            <tr><td>Attachment</td>
                                <td>" . @$checkpoints . "</td>
                                <td>Remarks</td>
                                <td>" . @$overreviewpoints . "</td></tr>
                            <tr><td>Existing PCB Code</td>
                                <td>" . @$reviewoutcomesub . "<input type='hidden' id='' name='typecnt' value='" . @$reviewoutcomesub . "'/>
                                    <input type='hidden' id='' name='reviewtypeecr' value='" . @$itemList->reviewtype . "'/></td>
                                <td>Existing PCB Description</td>
                                <td>" . $this->utilities->getecmShortText(@$reviewoutcomesub) . "</td></tr>
                            <tr><td>" . @$docecad . "</td></tr>        
                   </table>";



        $nav_tools['repeatedecad'] = "";
        $cd = 1;
        $listname = $this->ecm_db_model->gethistorydesigner(410, $requestno);
        foreach ($listname as $listli) { //exit();".$listli->hid."---
            $tr = "-";
            $to_day = date('Y-m-d', strtotime("+10days"));
            $dt = $this->ecm_db_model->getnoofcompleteddaysfuture(@$listli->date, $to_day);
            $noofdayscount = $this->ecm_db_model->enabledcategory(1500);
            $tr = date('d-m-Y', strtotime(@$dt[$noofdayscount - 1]['date']));

            $nav_tools['repeatedecad'] .= "<tr>
                        <td>" . @$cd . "</td>
                        <td>" . $this->ecm_db_model->getSelectionValue($listli->status) . "</td>
                        <td>" . $this->employeedetails->getName($listli->associate) . "</td>
                        <td>" . @$tr . "</td>
                        <td>1</td>
                        <td></td>
                        <td>" . @$listli->rfd . "</td>
                        <td>" . date('d-m-Y H:i:s', strtotime($listli->date)) . "
                        <img src='" . base_url() . "public/images/onebit_31.png' class='cursor_pointer'  width='15' height='15' onclick='return typefadereviewnew(" . $listli->hid . "," . $listli->repeatid . ");'/>
                        <!--</span><img src='" . base_url() . "public/images/delete.png' class='cursor_pointer'  width='15' height='15' onclick='return typefadeoutreviewnew(" . $listli->hid . ");'/></span>--></td></tr>";
            $nav_tools['repeatedecad'] .= "<tr><td id='tt" . $listli->hid . "' colspan='8' hidden></td></tr>";
            $cd++;
        }
        /*
        $nav_tools['designer_data']="";
        $listname=$this->ecm_db_model->gethistorydesigner(535,$requestno);
        foreach($listname as $listli){ //exit();".$listli->hid."---
            $nav_tools['designer_data'].="<tr><td>".$this->ecm_db_model->getSelectionValue($listli->status)."</td><td>".date('d-m-Y H:i:s',strtotime($listli->date))."
                    <img src='".base_url()."public/images/onebit_31.png' class='cursor_pointer'  width='15' height='15' onclick='return typefadereviewnew(".$listli->hid.",".$listli->repeatid.");'/><!--</span>
                    <img src='".base_url()."public/images/delete.png' class='cursor_pointer'  width='15' height='15' onclick='return typefadeoutreviewnew(".$listli->hid.");'/></span></td>--></tr>";
            $nav_tools['repeatedecad'].="<tr><td id='tt".$listli->hid."' colspan='2' hidden></td></tr>";
        }*/

        $nav_tools['revpart'] = $this->ecm_db_model->getrevlineitemlistcmt($requestno, 555, 545);

        $faipart = "<option value=''>--SELECT--</option>";
        $faipart1 = $this->ecm_db_model->category(580);
        foreach ($faipart1 as $i) {
            //$seleds="";if(@$ecadreviewn->reviewoutcome==$i->main){ $seleds="selected"; }
            $faipart .= "<option value='" . $i->main . "' >" . $i->category . "</option>";
        }

        $faidepartment = "<option value=''>--SELECT--</option>";
        $faidepartment1 = $this->ecm_db_model->category(585);
        foreach ($faidepartment1 as $i) {
            //$seleds="";if(@$ecadreviewn->reviewoutcome==$i->main){ $seleds="selected"; }
            $faidepartment .= "<option value='" . $i->subtype . "' >" . $i->category . "</option>";
        }
        $inviewofdept = $faidepartment;


        $faiaction = "<option value=''>--SELECT--</option>";
        $faiaction1 = $this->ecm_db_model->category(598);
        foreach ($faiaction1 as $i) {
            //$seleds="";if(@$ecadreviewn->reviewoutcome==$i->main){ $seleds="selected"; }
            $faiaction .= "<option value='" . $i->main . "' >" . $i->category . "</option>";
        }
        $faiass1 = "<option value=''>--SELECT--</option>";
        $faiass = $this->ecm_db_model->category(403);
        foreach ($faiass as $i) {
            $seleds = ""; //if(@$ecadreviewn->rcomittee==$i->subtype){ $seleds="selected"; }
            $faiass1 .= "<option value='" . $i->subtype . "' " . @$seleds . " >" . $i->category . "</option>";
        }

       

        $nav_tools['faip1'] = "";
        $faitab1 = $this->ecm_db_model->getfaiassitemlist($requestno, 600, 1);
        foreach ($faitab1 as $faitab1n) {
            $newtable = "";
            if ($faitab1n->changedesc == 604) {
                $newtable = "<table ><tr><td>Up to Date</td></tr>  
                         <tr><td>" . date('d-m-Y', strtotime($faitab1n->f14)) . "</td></tr></table>";
            } elseif ($faitab1n->changedesc == 605 || $faitab1n->changedesc == 606) {
                $newtable = "<table border='1' width='90%'  id='t339'  style='font-size: 12px;'>
                                <tr><td>Code</td><td>Description</td><td>Qty</td><td>Remarks</td></tr>";
                $newst = explode(',', $faitab1n->impact_comment);
                $newst1 = explode(',', $faitab1n->linecomments);
                $newst2 = explode(',', $faitab1n->comment);
                for ($k = 0; $k < count($newst); $k++) {
                    $newtable .= "<tr>
                                                <td>" . $newst[$k] . "</td>
                                                <td>" . $this->utilities->getecmShortText($newst[$k]) . "</td>
                                                <td>" . $newst1[$k] . "</td>
                                                <td>" . $newst2[$k] . "</td>   
                                           </tr>";
                }
                $newtable .= "</table>";
            }

            $noofdays = $this->ecm_db_model->getnoofcompleteddays(date('Y-m-d', strtotime(@$faitab1n->timestamp)), date('Y-m-d', strtotime(@$faitab1n->planningdate)));

            $nav_tools['faip1'] .= "<tr style='height:45px;'>
                                      <td>" . $faitab1n->docno . "</td>
                        <td>" . $this->utilities->getecmShortText($faitab1n->docno) . "</td>
                        <td>" . $faitab1n->revno . "</td>
                        <td>" . $faitab1n->details . "</td>
                        <td>" . $this->employeedetails->getName($faitab1n->bomdesigner) . "</td>
                        <td>" . date('d-m-Y H:i:s', strtotime($faitab1n->timestamp)) . "</td>        
                        <td>" . $this->ecm_db_model->getSelectionValue($faitab1n->changedesc) . "</td>
                        <td>" . @$newtable . "</td>
                        <td>" . $this->employeedetails->getName($faitab1n->responsible) . "</td>
                        <td>" . date('d-m-Y', strtotime($faitab1n->planningdate)) . "</td>
                        <td>2</td>
                        <td>" . @$noofdays . "</td>
                        <td>" . $faitab1n->podetails . "</td>
                        </tr>";


        }
        $nav_tools['faip2'] = "";
        $li = "1";
        $faitab1 = $this->ecm_db_model->getfaiassitemlist($requestno, 600, 2);
        foreach ($faitab1 as $faitab1n) {
            $nav_tools['faip2'] .= "<tr style='height:45px;'><td>" . $li . "</td>
                                      <td>" . @$faitab1n->changedesc . "</td>
                        <td>" . date('d-m-Y', strtotime(@$faitab1n->ivdate)) . "</td>
                        <td>" . @$faitab1n->faicode . "</td>
                        <td>" . $this->utilities->getecmShortText(@$faitab1n->faicode) . "</td>
                        <td>" . @$faitab1n->referanceno . "</td>
                        <!--<td>" . @$faitab1n->implementation . "</td>
                        <td>" . date('d-m-Y', strtotime(@$faitab1n->ivdfdate)) . "</td>--></tr>";
            $li++;
        }
        $nav_tools['faip3'] = "";
        $lif = "1";


        $respn = $faiass1;
        $faitab1 = $this->ecm_db_model->getfaiassitemlist($requestno, ('600,601'), 2);
        foreach ($faitab1 as $faitab1n) {

            $respn = str_replace("value='" . $faitab1n->faipostedby . "'", "selected value='" . $faitab1n->faipostedby . "'", $respn);

            $nav_tools['faip3'] .= "<tr style='height:45px;'><td><input type='hidden' id='faiitemnopla' name='faiitemnopla[]' value='" . $faitab1n->itemno . "' />" . $lif . "</td>
                                      <td>" . @$faitab1n->changedesc . "</td>
                        <td>" . date('d-m-Y', strtotime(@$faitab1n->ivdate)) . "</td>
                        <td>" . @$faitab1n->faicode . "</td>
                        <td>" . $this->utilities->getecmShortText(@$faitab1n->faicode) . "</td>
                        <td>" . @$faitab1n->referanceno . "</td>
                        <!--<td>" . @$faitab1n->implementation . "</td>
                        <td>" . date('d-m-Y', strtotime(@$faitab1n->ivdfdate)) . "</td>-->
                        <td><input type='text' class='classxprsdate' id='axprsrcdate' name='axprsrcdate[]' value='" . date('d-m-Y', strtotime(@$faitab1n->ivdfdate)) . "'/></td>
                        <td><input type='text' id='aprsgpass' name='aprsgpass[]' value='" . @$faitab1n->ivdateselection . "'/></td>
                        <td><input type='text' class='classprsdate' id='aprsdate' name='aprsdate[]' value='" . date('d-m-Y', strtotime(@$faitab1n->faidate)) . "'/></td>
                        <td><select style='width:90px;'id='faipostedbyfnew' name='faipostedbyfnew[]'>" . $respn . "</select></td>    
                        </tr>";
            $lif++;
            $respn = str_replace("selected", "", $respn);
        }

        //fai me

        $nav_tools['checkclear'] = $this->ecm_db_model->getreviewidtocheck($requestno, 427, 434);



        $tfai492 = 1;
        $ncdetails = "<option value=''>--SELECT--</option>";
        $ncdetails1 = $this->ecm_db_model->category(607);
        foreach ($ncdetails1 as $i) {
            $ncdetails .= "<option value='" . $i->main . "' >" . $i->category . "</option>";
        }

        $faidessatus = "<option value=''>--SELECT--</option>";
        $faidessatus1 = $this->ecm_db_model->category(614);
        foreach ($faidessatus1 as $i) {
            $faidessatus .= "<option value='" . $i->main . "' >" . $i->category . "</option>";
        }

        $faides = "<option value=''>--SELECT--</option>";
        //$meactivetypenew.="<option value='777777'>NOT REQUIRED</option>";
        $faides1 = $this->ecm_db_model->emp_randdmailmaster();
        foreach ($faides1 as $i) {
            $faides .= "<option value='" . $i->empcode . "' >" . $i->empname . "</option>";
        }

        $nav_tools['reviewtabdata'] = "";
        $lif = '1';
        $faitab1 = $this->ecm_db_model->getfaiassitemlist($requestno, ('600,601'), 2);
        foreach ($faitab1 as $faitab1n) {
            $nav_tools['reviewtabdata'] .= "<tr style='height:45px;'><td><input type='hidden'  value='" . $faitab1n->itemno . "' />" . $lif . "</td>
                                      <td>" . @$faitab1n->changedesc . "</td>
                        <td>" . date('d-m-Y', strtotime(@$faitab1n->ivdate)) . "</td>
                        <td>" . @$faitab1n->faicode . "</td>
                        <td>" . $this->utilities->getecmShortText(@$faitab1n->faicode) . "</td>
                        <td>" . @$faitab1n->referanceno . "</td>
                        <!--<td>" . @$faitab1n->implementation . "</td>-->
                        <td>" . date('d-m-Y', strtotime(@$faitab1n->ivdfdate)) . "</td>
                        <!--<td>" . @$faitab1n->ivstatus . "</td>-->
                        <td>" . @$faitab1n->ivdateselection . "</td>
                        <td>" . date('d-m-Y', strtotime(@$faitab1n->faidate)) . "</td></tr>";
            $lif++;
        }
        $nav_tools['faimeplanningdata'] = "";
        $dc = 1;
        $faiptab1 = $this->ecm_db_model->gethistoryplanning('599,601,1491', $requestno);
        foreach ($faiptab1 as $faiptab1list) {
            $nav_tools['faimeplanningdata'] .= "<tr>
                            <td>" . @$dc . "</td>
                            <td>" . $this->employeedetails->getName(@$faiptab1list->associate) . "</td>
                            <td>" . date('d-m-Y H:i:s', strtotime(@$faiptab1list->date)) . "</td>
                            <td>" . @$faiptab1list->rfd . "</td>    
                      </tr>";
            $dc++;
        }
        $max_time = array();
        $nav_tools['mereviewtab'] = ""; //*******************planning posting************
        $getitemList = $this->ecm_db_model->getinitemlist10($requestno, '1,2', 'ivimpact1', 776);
        //$getitemList=$this->ecm_db_model->getinitemlist($requestno,'1,2'); //to get all records under HOD  from db
        foreach ($getitemList as $itemList) {
            if ($itemList->faiaction == '596') {
                $faidepartment = "";
                $bert = explode(',', $itemList->faitdept);
                for ($qe = 0; $qe < count($bert); $qe++) {
                    $faidepartment .= $this->ecm_db_model->getSelectiontypeValue($bert[$qe]) . ",";
                }

                if (!empty($itemList->faimestatus)) {
                    $f1 = $this->ecm_db_model->getSelectionValue($itemList->faimestatus) . "<br/><textarea style='width :105px; height:35px;' readonly>" . $itemList->faicomments . "</textarea>";
                } else {
                    $f1 = "<select style='width:90%;' id='dept_randd' name='dept_randd" . $tfai492 . "'>" . $faidessatus . "</select><br/>
                                                <textarea style='width :90px; height:35px;' id='comments' class='' name='comments" . $tfai492 . "' ></textarea>";
                }
                if (!empty($itemList->faidesigner)) {
                    $f2 = $this->employeedetails->getName($itemList->faidesigner);
                } else {
                    $f2 = "<select style='width:90%;' id='mailtopro' name='mailtopro" . $tfai492 . "'>" . $faides . "</select>";
                }
                if (!empty($itemList->faidesinerfeedback)) {
                    $f5 = $this->ecm_db_model->getSelectionValue($itemList->faidesinerfeedback) . "<br/><textarea style='width :105px; height:35px;' readonly>" . $itemList->faidesinercomment . "</textarea>";
                } else {
                    $f5 = "-";
                }
                $nav_tools['mereviewtab'] .= "<tr style='height:45px;'>
                                     <td><input type='hidden' id='mefaiitemno' name='mefaiitemno[]' value='" . $itemList->itemno . "' />
                    " . $this->ecm_db_model->getSelectionValue($itemList->header) . "</td>
                                     <td>" . $this->ecm_db_model->getSelectionValue($itemList->itemcategory) . "</td>
                                     <td>" . $itemList->docno . "</td>
                                     <td>" . $this->utilities->getecmShortText($itemList->docno) . "</td>
                                     <td>" . $this->ecm_db_model->getSelectionValue($itemList->revno) . "</td>    
                                     <td>" . $this->ecm_db_model->getSelectionValue($itemList->implementation) . "</td>
                                     <td>" . $itemList->modified . "</td>
                                     <td>" . $itemList->faicode . "</td>
                                     <td>" . $this->utilities->getecmShortText($itemList->faicode) . "</td>
                                     <td>" . $this->ecm_db_model->getSelectionValue($itemList->faitype) . "</td>
                                     <td>" . @$faidepartment . "</td>
                                     <td>" . $this->ecm_db_model->getSelectionValue($itemList->faiaction) . "</td>
                                     <td>" . $itemList->pono . "</td>
                                     <td>" . date('d-m-Y', strtotime($itemList->planningdate)) . "</td>
                                     <td>" . $itemList->poremarks . "</td>
                                     <td style=' width : 10%;'>" . $f1 . $f2 . "</td>
                                     <td>" . $f5 . "</td> 
                                     </tr>";

                $ncdetailskd = $reviewcomite;//checkfai revert

                $t492new = 1;
                $faiprocess=$list->faiprocess;
                $nav_tools['mereviewtab'] .= "<tr ><td id='" . $itemList->itemno . "' colspan='18' style='border:none;'>
              <table border='1' id='borderhide' cellspacing='5' style=' width : 100%;border-spacing: 0px; font-size: 12px;'>
                                            <tr><td>FAI No</td><td>NC Details</td><td>NC  Description</td><td>FAI Reports</td> <td>Updated By</td>
                                            <td>Dept</td>   ";
                                           
                                            $nav_tools['mereviewtab'] .= "<td>Reply Date</td>
                                            <td>ME Conclusion</td><td>Designer Conclusion</td></tr>";
                $getitemListlo = $this->ecm_db_model->getmefaireviewbriditemlist($itemList->itemno); //print_r($getitemListlo);
                foreach ($getitemListlo as $getitemListlm) { //print_r($getitemListlo);
                    $atta = explode('|', $getitemListlm->me_study);
                    $attachm = "";
                    for ($c = 0; $c < count($atta); $c++) {
                        if (!empty($atta[$c])) {
                            $attachm .= "<a href='" . base_url() . "index.php/inbox/ecminbox/attachmentdwn/" . $atta[$c] . "'>FAI Report</a></br>";
                        }
                    }
                    $cost = explode('|', $getitemListlm->cost);
                    $costcm = "";
                    $costnew = array();
                    if (!empty($getitemListlm->ncupdate)) {
                        $costnew = explode(',', $getitemListlm->ncupdate);
                    } //print_r($costnew);//echo count($cost);
 
                        for ($q = 0; $q < count($cost); $q++) {
                            if(!empty($cost[$q])){
                            $costcm .= ($q + 1) . ")" . $cost[$q] . "  - " . $this->ecm_db_model->getSelectionValue(@$costnew[$q]) . "\n";
                            }
                        }
                        if(!empty($costcm)){
                            $costm1="<textarea style='width :105px; height:35px;' readonly>" . $costcm . "</textarea>";

                        }else{
                            $costm1="-";
                        }
                   
                    $f3 = "";
                    if (!empty($getitemListlm->tagno)) {
                        $f3 = $this->ecm_db_model->getSelectionValue($getitemListlm->tagno) . "<br/><textarea style='width :105px; height:35px;' readonly>" . $getitemListlm->reviewoutcome . "</textarea>";
                        ;
                    } else {
                        $revert="";
                        // if($getitemListlm->mmtag==1993){
                        //      $revert="<option value='1994'>".$this->ecm_db_model->getSelectionValue(1994)."</option>";
                        // }
                        $f3 = "<select id='tagno' name='tagno" . $tfai492 . $t492new . "' onchange='faiapplyrequired(this.value," . $tfai492 . $t492new . ");' >" . @$ncdetailskd .  $revert. "</select><br/> <textarea style='width :105px; height:35px;' id='reviewoutcome" . $tfai492 . $t492new . "' class='' name='reviewoutcome" . $tfai492 . $t492new . "' ></textarea>";
                    }
                    if (!empty($getitemListlm->designerfeedback)) {
                        $f6 = $this->ecm_db_model->getSelectionValue($getitemListlm->designerfeedback) . "<br/><textarea style='width :105px; height:35px;' readonly>" . $getitemListlm->overreviewpoints . "</textarea>";
                        ;
                    } else {
                        $f6 = "-";
                    }
                    if (!empty($getitemListlm->ncactive)) {
                        // $f4 = "<input type='checkbox' disabled checked/><br/>";
                        ;
                    } else {
                        $che = "";
                        if (empty($getitemListlm->tagno)) {
                            $che = "disabled";
                        }
                        // $f4 = "<input type='checkbox' id='ncactive' name='ncactive" . $tfai492 . $t492new . "' " . @$che . "/>";
                        $f4 = " <input type='hidden' id='horizantal' name='horizantal" . $tfai492 . $t492new . "' value='" . $getitemListlm->horizantal . "' />";
                    }
                  
                    $getposteddate=$this->ecm_db_model->gethidrowfai(intval($getitemListlm->reqdetails));
                    $faiprocess=$list->faiprocess;
                    $tr="";$trdts='';$noftaken='';
                    if($faiprocess==806 && !empty(@$getposteddate['date']) ){
                        
                        $trdts = $this->target_date_tab($requestno, array(66));
                        $tr = date('d-m-Y', strtotime($this->associatemodel->kpidays(date('Y-m-d', strtotime(@$getposteddate['date'])), $trdts)));
                        $noftaken=$this->ecm_db_model->getnoofcompleteddays(  date('Y-m-d', strtotime( @$getposteddate['date'])),date('Y-m-d', strtotime($getitemListlm->timestamp)));
                        
                        // echo $this->db->last_query();
                    }else if(!empty(@$getposteddate['date'])){
                        $dept=$getitemListlm->horizantal;
                        $arr=array(66);
                        if( $dept==1102){
                            $arr=array(61);
                        }else if($dept==1103){
                            $arr=array(62);
                        } else if($dept==1105){
                            $arr=array(63);
                        } else if($dept==1109){
                            $arr=array(64);
                        } else if($dept==1114){
                            $arr=array(65);
                        } else if($dept==1107){
                            $arr=array(65);
                        } else if($dept==1104 || $dept=='1104A' || $dept=='1104B'){
                            $to=array(900296,900587,900029,901044,901076,900641,901715,902468,900034);  
                        } else if($dept==1108){
                            $arr=array(65);
                        }
                        $trdts = $this->target_date_tab($requestno,  $arr);
                        $tr = date('d-m-Y', strtotime($this->associatemodel->kpidays(date('Y-m-d', strtotime(@$getposteddate['date'])), $trdts)));
                        $noftaken=$this->ecm_db_model->getnoofcompleteddays(  date('Y-m-d', strtotime( @$getposteddate['date'])),date('Y-m-d', strtotime($getitemListlm->timestamp)));
                     
                    }

                    $nav_tools['mereviewtab'] .= "
                                            <tr> 
                                            <td>" . $getitemListlm->rcomittee . "<input type='hidden' id='reviewid' name='reviewid" . $tfai492 . "[]' value='" . $getitemListlm->reviewid . "' /></td>
                                            <td>" . $this->ecm_db_model->getSelectionValue($getitemListlm->mmtag) . "</td>
                                            <td>". $costm1."</td>
                                            <td>" . $attachm . "</td>
                                           <td>" . $this->employeedetails->getName($getitemListlm->faiupdate) . "</td>
                                            <td>" .$this->ecm_db_model->getFaiDept($getitemListlm->horizantal) . "</td> ";  
                                            // if($faiprocess!=805) {
                                            //     $nav_tools['mereviewtab'] .= "        <td>" .   @$getposteddate['date']. "</td>  
                                                 
                                               
                                            //      <td>" .   $tr. "</td>  
                                            //       <td>".$noftaken."</td> 
                                            //           <td>" .     $trdts. "</td><td>" . @$getitemListlm->rfd_review . "</td>   ";
                                                      
                                            // }
                                   
                                               $nav_tools['mereviewtab'] .= " <td>" . date('d-m-Y', strtotime($getitemListlm->timestamp)) . "</td>
                                           <td>" . $f3 . "</td>
                                            <td>" . @$f6 . "</td>
                                           <td>" . @$f4 . "</td>
                                               </tr>";
                    $t492new++;
                    array_push($max_time, @$getitemListlm->timestamp);
                }
                $nav_tools['mereviewtab'] .= "</table> </td></tr>";
                $tfai492++;
            }
        }
        //print_r($max_time);
        //$max_time=array('2019-06-05 10:15:15','2019-05-21 10:15:15','2019-05-02 10:15:15','2019-06-25 10:15:15','2019-05-03 10:15:15','2019-06-01 10:15:15');
        sort($max_time);
        $finaldated = @$max_time[sizeof($max_time) - 1]; //."<br/>".$max_time[0]."<br>".$max_time[1]."<br>".$max_time[2]."<br>".$max_time[3]."<br>".$max_time[4]."<br>".$max_time[5];
        $docnew = "";
        $noofdays = $this->ecm_db_model->getnoofcompleteddays(date('Y-m-d', strtotime(@$finaldated)), date('Y-m-d'));
        $noofdayscount = $this->ecm_db_model->enabledcategory(1491);
        if (@$noofdays > @$noofdayscount) {
            $docnew .= "Reason For Delay 
                                      <textarea  id='rfdid' name='rfdid' style='width :105px; height:35px;' ></textarea>";
        }
        $nav_tools['docnew'] = @$docnew;

        $activedrwname1 = "<option value=''>--SELECT--</option>";
        $activedrwname1li = $this->ecm_db_model->category(403);
        foreach ($activedrwname1li as $i) {
            $activedrwname1 .= "<option value='" . $i->subtype . "' >" . $i->category . "</option>";
        }
        $activebomname2 = "<option value=''>--SELECT--</option>";
        $activebomname2li = $this->ecm_db_model->category(403);
        foreach ($activebomname2li as $i) {
            $activebomname2 .= "<option value='" . $i->subtype . "' >" . $i->category . "</option>";
        }


        $nav_tools['planningme'] = "";
        $md = 1;
        $rfdg = 0;
        $getitemList = $this->ecm_db_model->getplanningdata($requestno, 'ivimpact', 776); //print_r($getitemList);
        foreach ($getitemList as $itemList) {
            $rev = "";
            $styletag = "";

            if ($itemList->header == '151' || $itemList->header == '344' || $itemList->header == '345') {
                $rfdg = 1;
            }

            if ($itemList->type == '3') {
                $rev = $itemList->revno;
                $styletag = 'background-color:#F0F8FF';
            } else {
                $rev = $this->ecm_db_model->getSelectionValue($itemList->revno);
            }

            $addtion = "";
            if ($itemList->type == '1' && $itemList->implementation == '677' && $itemList->planningstatus != '700') {
                $addtion .= $this->ecm_db_model->getSelectionValue(@$itemList->planningstatus) . "<br/><span>Rework Qty - " . @$itemList->planningpoqty . "
                    <br/>PRS NO &nbsp;&nbsp;&nbsp;&nbsp; - " . @$itemList->planningpono . "</span>";
            }


            //print_r($getmplanList);
            $getmplanList = $this->ecm_db_model->getmaterailarrange($itemList->itemno, 3);
            $thirdvariable = "";
            if ($itemList->planningfeedback2 != '700' && !empty($getmplanList)) {

                $thirdvariable .= "
                               <table border='1' class='crhide" . $itemList->itemno . "' hidden id='borderhide'  cellspacing='5' style=' width : 100%; background-color:#ffcccc; border-spacing: 0px; font-size: 12px;'>
                               <tr><td>Sup Name/PO No</td>
                                    <td>Raw Material Stage Qty/Exp Date</td>
                                    <td>Intermediate Stage Qty/Attachment</td>
                                  <td>Finished Qty</td>
                                  <td>Action</td>
                                  <td>Attachment</td></tr>";

                foreach ($getmplanList as $getmplanListmk) {
                    $link = "-";
                    if (!empty($getmplanListmk->ncupdate)) {
                        $link = "<a href='" . base_url() . "index.php/inbox/ecminbox/attachmentdwn/" . $getmplanListmk->ncupdate . "'>Attachment</a>";
                    }

                    $thirdvariable .= "<tr><td>" . @$getmplanListmk->me_study . "</td>
                                     <td>" . @$getmplanListmk->cost . "</td>
                                     <td>" . @$getmplanListmk->rcomittee . "</td>
                                     <td>" . @$getmplanListmk->comments . "</td>
                                     <td>" . $this->ecm_db_model->getSelectionValue(@$getmplanListmk->horizantal) . "</td>
                                     <td>" . $link . "</td></tr>";
                }
                $thirdvariable .= "</table>";
            }
            $getplanListr = $this->ecm_db_model->getmaterailarrange($itemList->itemno, 4);
            foreach ($getplanListr as $getplanListmknew)
                ; //print_r($getplanList);
            if ($itemList->planningfeedback2 != '700' && !empty($getplanListr)) {
                $link = "-";
                if (!empty($getplanListmknew->ncupdate)) {
                    $link = "<a href='" . base_url() . "index.php/inbox/ecminbox/attachmentdwn/" . $getplanListmknew->ncupdate . "'>Attachment</a>";
                }

                $thirdvariable .= "<table  border='1'  id='borderhide' hidden  class='crhide" . $itemList->itemno . "'  cellspacing='5' style=' width : 100%; background-color:#ffcccc; border-spacing: 0px; font-size: 12px;'><tr>
                     <td>PO No</td>
                       <td>Exp Date</td>
                       <td>Attachment</td></tr><tr><td>" . @$getplanListmknew->rcomittee . "</td><td>" . date('d-m-Y', strtotime(@$getplanListmknew->date)) . "</td>
                                     <td>" . $link . "</td></tr></table>";
            }
            $fdate = "";
            if ($itemList->planningfeedback1 == '684') {
                $fdate .= "<br/>" . date('d-m-Y', strtotime($itemList->fdate));
            }
            $nav_tools['planningme'] .= "<tr style='height:45px; " . $styletag . "' >
                                     
                                      <td><input type='hidden' id='xxfaiitemno' name='ppfaiitemno[]' value='" . $itemList->itemno . "' />
                    <img src='" . base_url() . "public/images/onebit_31.png' class='cursor_pointer'  width='15' height='15' 
                                                    onclick='return ecmhidedata(" . $itemList->itemno . ");'/>"
                . $this->ecm_db_model->getSelectionValue($itemList->header) . "</td>
                                     <td>" . $this->ecm_db_model->getSelectionValue($itemList->itemcategory) . "</td>
                                     <td>" . $itemList->docno . "</td>
                                     <td onclick='return getHistory(" . $t1 . ",1)' onMouseLeave='return hidegetHistory(" . $t1 . ",1)' >
                                     " . substr($this->utilities->getecmShortText($itemList->docno), 0, 19) . $dots1 . "
                                     </td>
                                     <td>" . $this->utilities->getecmUOMText($itemList->docno) . "</td>
                                     <td >" . $rev . "</td>
                                     <td onclick='return getHistory(" . $t1 . ",2)' onMouseLeave='return hidegetHistory(" . $t1 . ",2)' >
                                         " . substr($this->ecm_db_model->getSelectionValue($itemList->changedesc), 0, 19) . $dots2 . "
                                     </td>
                                     <td onclick='return getHistory(" . $t1 . ",3)' onMouseLeave='return hidegetHistory(" . $t1 . ",3)'>
                                         " . substr($itemList->details, 0, 19) . $dots3 . "
                                     </td> 
                                     <td onclick='return getHistory(" . $t1 . ",4)' onMouseLeave='return hidegetHistory(" . $t1 . ",4)'>
                                         " . substr($this->ecm_db_model->getSelectionValue($itemList->implementation), 0, 19) . $dots4 . "
                                     <!--<input type='hidden' id='xxinviewofitemno' name='inviewofitemno[]' value='" . $itemList->itemno . "' />-->
                                     </td>
                                     <td  style='background-color:#ccffcc;'>" . $this->ecm_db_model->getSelectionValue(@$itemList->planningfeedback1) . $fdate . "</td>
                                     <td  style='background-color:#ccffcc;'>" . @$addtion . "</td>
                                     <td  style='background-color:#ccffcc;'>" . $this->ecm_db_model->getSelectionValue(@$itemList->planningfeedback2) . "</td>
                                     <td>" . $itemList->planningcycle . "</td>   
                                     <td>" . $itemList->vplanningcycle . "</td>
                                     <td>" . @$itemList->podetails . "</td>    
                                     </tr>";
            //$dochide="";if($itemList->type =='2'){ $dochide="hidden"; }
            $ff14 = "";
            if (!empty($itemList->f14) && ($itemList->f14 != '1970-01-01') && ($itemList->f14 != '0000-00-00')) {
                $ff14 = date('d-m-Y', strtotime(@$itemList->f14));
            }
            $doc = "<table  border='1'  id='borderhide' cellspacing='5' style=' width : 100%; background-color:#cccccc; border-spacing: 0px; font-size: 12px;'>
                     <thead  style=' font-weight: bold;'>
                            <tr >   
                                    <th>SAP Code</th>
                                    <th>MRP included stock(U)</th>
                                    <!--<th>MRP included stock(Q)</th>-->
                                    <th>MRP excluded stock(U)</th>
                                    <!--<th>MRP excluded stock(Q)</th>-->
                                    <th>S/F stock(1108)</th>
                                    <th>Stock at vendor</th>
                                    <th>Open MRS</th>
                                    <th>Open PO</th>
                                    <th>Open PRS</th>
                                    <th>Unit Price</th>
                                    <th>Total stock price</th>
                                    <th>Stock date</th>
                            </tr></thead>
                        <tr >
                                <td><input style='width :65px;' type='text' value='" . @$itemList->f15 . "' name='f15[]'/></td>
                                <td><input  type='hidden' value='" . @$itemList->itemno . "' id='planitem' name='planitem[]' />
                                <input style='width :65px;' type='text' value='" . @$itemList->f1 . "' name='f1[]' /></td>
                                <td><input style='width :65px;' type='text' value='" . @$itemList->f2 . "' name='f2[]'/></td>
                                <td><input style='width :65px;' type='text' value='" . @$itemList->f3 . "' name='f3[]'/></td>
                                <td><input style='width :65px;' type='text' value='" . @$itemList->f4 . "' name='f4[]'/></td>
                                <td><input style='width :65px;' type='text' value='" . @$itemList->f5 . "' name='f5[]'/></td>
                                <td><input style='width :65px;' type='text' value='" . @$itemList->f6 . "' name='f6[]'/></td>
                                <td><input style='width :65px;' type='text' value='" . @$itemList->f7 . "' name='f7[]'/></td>
                                <td><input style='width :65px;' type='text' value='" . @$itemList->f8 . "' name='f8[]'/></td>
                                <td><input style='width :65px;' type='text' value='" . @$itemList->f9 . "' name='f9[]'/></td><!--
                                <td><input style='width :65px;' type='text' value='" . @$itemList->f10 . "' name='f10[]'/></td>
                                <td><input style='width :65px;' type='text' value='" . @$itemList->f11 . "' name='f11[]'/></td>
                                <td><input style='width :65px;' type='text' value='" . @$itemList->f12 . "' name='f12[]'/></td>
                                <td><input style='width :65px;' type='text' value='" . @$itemList->f13 . "' name='f13[]'/></td>-->
                                <td><input style='width :105px;' type='text' value='" . @$ff14 . "' name='f14[]' class='f14'/></td>
                        </tr></table>
                        ";


            $nav_tools['planningme'] .= "<tr class='crhide" . $itemList->itemno . "' hidden  ><td colspan='15'  style='border:none;'>" . @$doc . "</td></tr>";

            //echo $itemList->itemno."  -- ";

            $getsubitemList = $this->ecm_db_model->getsubitemlist($itemList->itemno, '3'); //to get all records under HOD  from db
            foreach ($getsubitemList as $subitemList) {


                $getmplanList = $this->ecm_db_model->getmaterailarrange($subitemList->itemno, 3);

                $thirdvariable = ""; //if(!empty($getmplanList)){
                if ($subitemList->planningfeedback2 != '693' && !empty($getmplanList)) {

                    $thirdvariable .= "
                                   <table border='1'  class='crhide" . $subitemList->itemno . "' hidden id='borderhide' cellspacing='5' style=' width : 100%; background-color:#ffcccc; border-spacing: 0px; font-size: 12px;'><tr>
                                   <td>Sup Name/PO No</td>
                                        <td>Raw Material Stage Qty/Exp Date</td>
                                        <td>Intermediate Stage Qty/Attachment</td>
                                      <td>Finished Qty</td>
                                      <td>Action</td>
                                      <td>Attachment</td></tr>";
                    foreach ($getmplanList as $getmplanListmk) {

                        $link = "-";
                        if (!empty($getmplanListmk->ncupdate)) {
                            $link = "<a href='" . base_url() . "index.php/inbox/ecminbox/attachmentdwn/" . $getmplanListmk->ncupdate . "'>Attachment</a>";
                        }


                        $thirdvariable .= "<tr><td>" . @$getmplanListmk->me_study . "</td>
                                         <td>" . @$getmplanListmk->cost . "</td>
                                         <td>" . @$getmplanListmk->rcomittee . "</td>
                                         <td>" . @$getmplanListmk->comments . "</td>
                                         <td>" . $this->ecm_db_model->getSelectionValue(@$getmplanListmk->horizantal) . "</td>
                                         <td>" . $link . "</td></tr>";
                    }
                    $thirdvariable .= "</table>";
                }
                $getmplanList = $this->ecm_db_model->getmaterailarrange($subitemList->itemno, 4);
                if ($subitemList->planningfeedback2 == '693' && !empty($getmplanList)) {
                    foreach ($getmplanList as $getmplanListmk)
                        ;
                    $link = "-";
                    if (!empty($getmplanListmk->ncupdate)) {
                        $link = "<a href='" . base_url() . "index.php/inbox/ecminbox/attachmentdwn/" . $getmplanListmk->ncupdate . "'>Attachment</a>";
                    }

                    $thirdvariable .= "<table  border='1' class='crhide" . $subitemList->itemno . "' hidden id='borderhide' cellspacing='5' style=' width : 100%;background-color:#ffcccc;  border-spacing: 0px; font-size: 12px;'><tr><td>PO No</td>
                           <td>Exp Date</td>
                           <td>Attachment</td></tr><tr><td>" . @$getmplanListmk->rcomittee . "</td><td>" . date('d-m-Y', strtotime(@$getmplanListmk->date)) . "</td>
                                         <td>" . $link . "</td></tr></table>";
                }

                //}    
                $spantag = "";
                if ($subitemList->planningfeedback2 == '693') {
                    $spantag .= "<span ><br/>
                        PRS NO - " . @$subitemList->planningpono . "<br/>
                        PRS Qty - " . @$subitemList->planningpoqty . "</span>";
                }

                $nav_tools['planningme'] .= "<tr style='background-color:#F0F8FF'>
                                     <td>
                    <img src='" . base_url() . "public/images/onebit_31.png' class='cursor_pointer'  width='15' height='15' 
                                                    onclick='return ecmhidedata(" . $subitemList->itemno . ");'/></td><td>-<!--<input type='hidden' id='itemnochild' name='itemnochild[]' value='" . @$subitemList->itemno . "' />
                                     <input type='hidden' id='litemno' name='litemno[]' value='" . @$subitemList->itemno . "' />-->
                                     </td>
                                     <td>" . $subitemList->docno . "</td>
                                     <td onclick='return getHistorybomsub(" . $tc1 . ",1)' onMouseLeave='return hidegetHistorybomsub(" . $tc1 . ",1)' >
                                         " . $this->utilities->getecmShortText($subitemList->docno) . "</td>
                                     
                                     <td>" . $this->utilities->getecmUOMText($subitemList->docno) . "</td><td>$subitemList->revno</td>
                                     <td>" . $this->ecm_db_model->getSelectionValue($subitemList->changedesc) . "</td>
                                     <td>" . $subitemList->details . "</td>
                                     <td>" . $this->ecm_db_model->getSelectionValue($subitemList->matcat) . "</td>
                                     <td>" . $this->ecm_db_model->getSelectionValue($subitemList->bomcat) . "</td>
                                         <td style='background-color:#ccffcc;'>-</td>
                                     <td style='background-color:#ccffcc;'>" . $this->ecm_db_model->getSelectionValue(@$subitemList->planningfeedback2) . $spantag . "</td>
                                <td></td><td></td><td></td></tr>";
                $tc1++;
                $fdf14 = "";
                if (!empty($subitemList->f14) && ($subitemList->f14 != '1970-01-01') && ($subitemList->f14 != '0000-00-00')) {
                    $fdf14 = date('d-m-Y', strtotime(@$subitemList->f14));
                }
                $doc = "<table border='1' id='borderhide' cellspacing='5' style=' width : 100%;background-color:#cccccc;  border-spacing: 0px; font-size: 12px;'>
                     <thead  style='  font-weight: bold;'>
                            <tr>    <th>SAP Code</th>
                                    <th>MRP included stock(U)</th>
                                    <th>MRP excluded stock(U)</th>
                                    <th>S/F stock(1108)</th>
                                    <th>Stock at vendor</th>
                                    <th>Open MRS</th>
                                    <th>Open PO</th>
                                    <th>Open PRS</th>
                                    <th>Unit Price</th>
                                    <th>Total stock price</th>
                                    <th>Stock date</th>
                            </tr></thead>
                        <tr>
                                <td>" . @$subitemList->docno . "</td>
                                <td><input  type='hidden' value='" . $subitemList->itemno . "' id='planitem' name='planitem[]' />
                                <input style='width :65px;' type='text' value='" . @$subitemList->f1 . "' name='f1[]' /></td>
                                <td><input style='width :65px;' type='text' value='" . @$subitemList->f2 . "' name='f2[]'/></td>
                                <td><input style='width :65px;' type='text' value='" . @$subitemList->f3 . "' name='f3[]'/></td>
                                <td><input style='width :65px;' type='text' value='" . @$subitemList->f4 . "' name='f4[]'/></td>
                                <td><input style='width :65px;' type='text' value='" . @$subitemList->f5 . "' name='f5[]'/></td>
                                <td><input style='width :65px;' type='text' value='" . @$subitemList->f6 . "' name='f6[]'/></td>
                                <td><input style='width :65px;' type='text' value='" . @$subitemList->f7 . "' name='f7[]'/></td>
                                <td><input style='width :65px;' type='text' value='" . @$subitemList->f8 . "' name='f8[]'/></td>
                                <td><input style='width :65px;' type='text' value='" . @$subitemList->f9 . "' name='f9[]'/></td><!--
                                <td><input style='width :65px;' type='text' value='" . @$subitemList->f10 . "' name='f10[]'/></td>
                                <td><input style='width :65px;' type='text' value='" . @$subitemList->f11 . "' name='f11[]'/></td>
                                <td><input style='width :65px;' type='text' value='" . @$subitemList->f12 . "' name='f12[]'/></td>
                                <td><input style='width :65px;' type='text' value='" . @$subitemList->f13 . "' name='f13[]'/></td>-->
                                <td><input style='width :105px;' type='text' value='" . @$fdf14 . "' name='f14[]' class='f14'/></td>
                        </tr></table>
                        ";

                $nav_tools['planningme'] .= "<tr class='crhide" . $subitemList->itemno . "' hidden><td colspan='15' style='border:none;'>" . $doc . "</td></tr>";
                /* 
                 if($subitemList->changedesc=='89' && ($itemList->implementation=='83' || $itemList->implementation=='84' ||
                     $itemList->implementation=='85' || $itemList->implementation=='678')){
                 $getmatListbom=$this->ecm_db_model->getmaterailarrange($subitemList->itemno,2);
                 foreach($getmatListbom as $getmatListbommk);//print_r($getmatListbom);
                 //echo @$getmatListbommk->mmtag;
                 $matarran=str_replace("value='".@$getmatListbommk->mmtag."'","selected value='".@$getmatListbommk->mmtag."'",$matarran);
                 $activename1=str_replace("value='".@$getmatListbommk->reviewoutcome."'","selected value='".@$getmatListbommk->reviewoutcome."'",$activename1);
                 $activename2=str_replace("value='".@$getmatListbommk->dept_randd."'","selected value='".@$getmatListbommk->dept_randd."'",$activename2);
                 
                 
                 $nav_tools['planningme'].="<tr style='' ><td colspan='14' style='border:none;'  >
                         <table border='1' id='borderhide' class='crhide".$subitemList->itemno."' cellspacing='5' style=' width : 100%; border-spacing: 0px;background-color: #ccccff; font-size: 12px;'>
                         <tr ><td >Material Arranged By</td><td colspan='5' >&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                         <input type='hidden' id='pbomaritemno' name='pbomaritemno[]' value='".@$subitemList->itemno."' />
                         <input type='hidden' id='pbommareviewid' name='pbommareviewid[]' value='".@$getmatListbommk->reviewid."' /> 
                         <select  id='pbommatarran' name='pbommatarran[]' onchange='return typefmaterailbomnew(".$subitemList->itemno.",this.value);' >".$matarran."</select></td></tr>";
                 $hidetdnew="hidden";$hidetd="hidden";
                 if(@$getmatListbommk->mmtag==674){ $hidetd="";}
                 if(@$getmatListbommk->mmtag==673){ $hidetd=""; $hidetdnew="";}
                 
                 $nav_tools['planningme'].="<tr id='mh".$subitemList->itemno."' ".$hidetd."><td  >Responsibility</td><td >Remarks</td><td >Qty</td>
                         <td class='mhs".$subitemList->itemno."' ".$hidetd." ".$hidetdnew.">Gate Pass No</td><td class='mhs".$subitemList->itemno."' ".$hidetd." ".$hidetdnew.">Send To</td>
                         <td class='mhs".$subitemList->itemno."' ".$hidetd." ".$hidetdnew.">Expected Date</td>";
                 //}
                 $nav_tools['planningme'].="</tr><tr id='mhv".$subitemList->itemno."' ".$hidetd." ><td ><select  id='pbomresarran' name='pbomresarran[]'  >".$activename1."</select></td>
                         <td  ><textarea style='width :105px; height:35px;' id='pbomirmks' name='pbomirmks[]' >".@$getmatListbommk->cost."</textarea></td>
                         <td  ><input  style='width: 90px;' type='text' id='pbomiqty' name='pbomiqty[]' value='".@$getmatListbommk->ncupdate ."'/></td>";
                 //if(@$getmatListbommk->mmtag==673){            
                 $nav_tools['planningme'].="<td class='mhsr".$subitemList->itemno."' ".$hidetd." ".$hidetdnew."><input  style='width: 40px;' type='text' id='pbomigpn' name='pbomigpn[]' value='".@$getmatListbommk->checkpoints ."'/></td>
                         <td class='mhsr".$subitemList->itemno."' ".$hidetd." ".$hidetdnew."><select  id='pbomisent' name='pbomisent[]'  >".$activename2."</select></td>
                         <td class='mhsr".$subitemList->itemno."' ".$hidetd." ".$hidetdnew."><input  style='width: 90px;' type='text' id='pbomidate' name='pbomidate[]' value='".date('d-m-Y',strtotime(@$getmatListbommk->date))."' class='pbomidate'/></td>";
                 // }
                 $nav_tools['planningme'].="</tr></table></td></tr>";
                 
                     $matarran=str_replace("selected","",$matarran);
                     $activename1=str_replace("selected","",$activename1);
                     $activename2=str_replace("selected","",$activename2);         
                 } */
                if (!empty($thirdvariable)) {
                    $nav_tools['planningme'] .= "<tr  ><td colspan='14' style='border:none;'>" . @$thirdvariable . "</td></tr>";
                    $thirdvariable = "";
                }
            }



            //At present alternative parts are not available, please proceed $ 


            if ($itemList->header == '12' || $itemList->itemcategory == '151') {

                $getmatList = $this->ecm_db_model->getmaterailarrange($itemList->itemno, 1);
                foreach ($getmatList as $getmatListmk)
                    ;

                $matarran = str_replace("value='" . @$getmatListmk->mmtag . "'", "selected value='" . @$getmatListmk->mmtag . "'", $matarran);
                $activename1 = str_replace("value='" . @$getmatListmk->reviewoutcome . "'", "selected value='" . @$getmatListmk->reviewoutcome . "'", $activename1);
                $activename2 = str_replace("value='" . @$getmatListmk->dept_randd . "'", "selected value='" . @$getmatListmk->dept_randd . "'", $activename2);


                $nav_tools['planningme'] .= "<tr><td colspan='14'   style='border:none;'>
                        <table border='1' id='borderhide' class='crhide" . $itemList->itemno . "' cellspacing='0' 
                            style=' width : 100%; background-color: #ccccff; font-size: 12px;' hidden>
                        <tr><input type='hidden' id='pdwgmareviewid' name='pdwgmareviewid" . $md . "' value='" . @$getmatListmk->reviewid . "' />
                        <input type='hidden' id='drwaritemno' name='drwaritemno" . $md . "' value='" . $itemList->itemno . "' />
                            <td colspan=''>Modified rev No</td>
                        <td><textarea style='width :105px; height:35px;' id='drwmno' name='drwmno" . $md . "' >" . @$getmatListmk->horizantal . "</textarea></td>
                        <td>Change Description</td>
                        <td><textarea style='width :105px; height:35px;' id='changedesc' name='changedesc" . $md . "' >" . @$getmatListmk->me_study . "</textarea></td></tr>";

                if ($itemList->implementation == '677') {
                    $link = "-";
                    if (!empty($getmatListmk->rcomittee)) {
                        $link = "<a href='" . base_url() . "index.php/inbox/ecminbox/attachmentdwn/" . @$getmatListmk->rcomittee . "'>Attachment</a>";
                    }
                    $nav_tools['planningme'] .= "<tr><td colspan=''>Rework Cost</td>
                    <td><textarea style='width :105px; height:35px;' id='reworkcst' name='reworkcst" . $md . "' >" . @$getmatListmk->comments . "</textarea></td>
                    <td colspan=''>Rework Drawing &nbsp;&nbsp;&nbsp;" . $link . "</td>
                    <td><input type='file' style='width :105px; height:35px;' id='reworkatta' name='reworkatta" . $md . "' /></td></tr>";
                } /*
               elseif($itemList->implementation=='678' && $itemList->itemcategory !='129'){
                   
               $nav_tools['planningme'].="<tr><td colspan=''>Material Arranged By</td><td colspan='5'> 
                       <select  id='drwmatarran' name='drwmatarran".$md."' onchange='return typefmaterail(".$itemList->itemno.",this.value);' >".$matarran."</select></td></tr>";
                       $hidetdnew="hidden";$hidetd="hidden";
                       if(@$getmatListmk->mmtag==674){ $hidetd=""; }
                       if(@$getmatListmk->mmtag==673){ $hidetd=""; $hidetdnew=""; }
                       
                       //if(@$getmatListmk->mmtag==673 || @$getmatListmk->mmtag==674){
                       $nav_tools['planningme'].="
                       <tr id='madrw".$itemList->itemno."' $hidetd ><td>Responsibility</td><td>Remarks</td><td>Qty</td>";
                            //if(@$getmatListmk->mmtag==673){
                           $nav_tools['planningme'].="<td class='mavdrw".$itemList->itemno."' $hidetd $hidetdnew >Gate Pass No</td>
                               <td class='mavdrw".$itemList->itemno."' $hidetd $hidetdnew>Send To</td>
                            <td class='mavdrw".$itemList->itemno."' $hidetd $hidetdnew>Expected Date</td>"; 
                           //}
                           $nav_tools['planningme'].="</tr>";
                       //}if(@$getmatListmk->mmtag==673 || @$getmatListmk->mmtag==674){
                       $nav_tools['planningme'].="<tr id='masvdrw".$itemList->itemno."' $hidetd>
                               <td><select  id='drwresarran' name='drwresarran".$md."'  >".$activename1."</select></td>
                       <td><textarea style='width :105px; height:35px;' id='drwirmks' name='drwirmks".$md."' >".@$getmatListmk->cost."</textarea></td>
                       <td><input  style='width: 40px;' type='text' id='drwiqty' name='drwiqty".$md."' value='".@$getmatListmk->ncupdate ."'/></td>";
                       //if(@$getmatListmk->mmtag==673){
                       $nav_tools['planningme'].="<td class='masdrw".$itemList->itemno."' $hidetd $hidetdnew ><input  style='width: 90px;' type='text' id='drwigpn' name='drwigpn".$md."' value='".@$getmatListmk->checkpoints ."'/></td>
                       <td class='masdrw".$itemList->itemno."' $hidetd $hidetdnew ><select  id='drwisent' name='drwisent".$md."'  >".$activename2."</select></td>
                       <td class='masdrw".$itemList->itemno."' $hidetd $hidetdnew ><input  style='width: 90px;' type='text' id='drwidate' name='drwidate".$md."' value='".date('d-m-Y',strtotime(@$getmatListmk->date))."' class='drwidate'/></td>";
                           //}
                            $nav_tools['planningme'].="</tr>";
                       //}
               
               
               
                           $matarran=str_replace("selected","",$matarran);
                           $activename1=str_replace("selected","",$activename1);
                           $activename2=str_replace("selected","",$activename2);         
                   }*/
                $md++;
                $nav_tools['planningme'] .= "</table></td></tr>";
            }
            if (!empty($thirdvariable)) {
                $nav_tools['planningme'] .= "<tr  ><td colspan='14' 
                                                        style='border:none;' >" . @$thirdvariable . "</td></tr>";
            }

        }
        $nav_tools['planningme'] .= "<input type='hidden' name='noinloop' value='" . ($md - 1) . "'/>";

        //$ecadreview=$this->ecm_db_model->getreviewbriditemlist($requestno,492);
        //foreach($ecadreview as $ecadreviewn);//print_r($ecadreview);

        $nav_tools['planningmehisver'] = "";

        $listname = $this->ecm_db_model->gethistoryplanning('939,940', $requestno); //print_r($listname);
        foreach ($listname as $listli) {
            $dattachment_plan = "";
            if (!empty($listli->attachment)) {
                $dattachment_plan = "<a href='" . base_url() . "/index.php/inbox/ecminbox/attachmentdwn/" . @$listli->attachment . "'>Attachment</a>";
            }
            $nav_tools['planningmehisver'] .= "<tr>
                        <td>" . $this->ecm_db_model->getSelectionValue(@$listli->userstatus) . "</td>
                        <td>" . @$listli->comment . "</td>
                        <td>" . $dattachment_plan . "</td>
                        <td>" . $this->employeedetails->getName(@$listli->associate) . "</td>
                        <td>Iteration - " . @$listli->repeatid . "</td>
                        <td>" . date('d-m-Y H:i:s', strtotime(@$listli->date)) . "</td></tr>";
        }


        $nav_tools['planningmehis'] = "";
        $bgo = 0;
        $prevlineitemno='947'; $arr=array();    $pl_ite=0;
        $timestamp=array();  $arr=array(); $prevlineitemnon=array(); 
        $listname = $this->ecm_db_model->gethistoryplanning('679,681,710,720,1911,2047', $requestno); //print_r($listname);
        foreach ($listname as $listli) {
            if(!isset($prevlineitemnon[$listli->repeatid])){
                $prevlineitemnon[$listli->repeatid]='947';
            }

            $cmt = "";
            $rfd = "";
            if (@$listli->lineitemno == '718' && empty($listli->comment)) {

                $hisde = $this->ecm_db_model->gethidrejectstatus(@$listli->hid);
                foreach ($hisde as $hisdelist)
                    ;

                $noofdays = $this->ecm_db_model->getnoofcompleteddays(date('Y-m-d', strtotime(@$hisdelist->date)), date('Y-m-d'));
                $noofdayscount = $this->ecm_db_model->enabledcategory(1487);

                $cmt = "<textarea id='replycmt' name='replycmt[]' style='width :105px; height:35px;'></textarea>";
                if (@$noofdays > @$noofdayscount) {
                    $rfd = "<textarea id='rfd' name='rfd[]' style='width :105px; height:35px;'></textarea>";
                }
            } elseif (@$listli->lineitemno == '719' && empty($listli->comment)) {

                $hisde = $this->ecm_db_model->gethidrejectstatus(@$listli->hid);
                foreach ($hisde as $hisdelist)
                    ;

                $noofdays = $this->ecm_db_model->getnoofcompleteddays(date('Y-m-d', strtotime(@$hisdelist->date)), date('Y-m-d'));
                $noofdayscount = $this->ecm_db_model->enabledcategory(1487);

                $cmt = "<textarea id='replycmt' name='replycmt[]' style='width :105px; height:35px;'></textarea>";
                if (@$noofdays > @$noofdayscount) {
                    $rfd = "<textarea id='rfd' name='rfd[]' style='width :105px; height:35px;'></textarea>";
                }
            } else {
                $cmt = $listli->comment . "<textarea id='replycmt' name='replycmt[]' style='width :105px; height:35px;' hidden></textarea>";
                $rfd = @$listli->rfd . "<textarea id='rfd' name='rfd[]' style='width :105px; height:35px;' hidden></textarea>";
            }

            $dattachment = "";
            if (!empty($listli->attachment)) {
                $dattachment = "<a href='" . base_url() . "index.php/inbox/ecminbox/attachmentdwn/" . @$listli->attachment . "'>Attachment</a>";
            }
            $dcode = $this->employeedetails->getDeptCode($listli->associate);
            if ($rfdg == 1 && $dcode == '1304') {
                //$noofdays=$this->ecm_db_model->getnoofcompleteddays(date('Y-m-d',strtotime(@$hisdelist->date)),date('Y-m-d'));
                $noofdayscount = $this->ecm_db_model->enabledcategory(1488);
            } else {
                //$noofdays=$this->ecm_db_model->getnoofcompleteddays(date('Y-m-d',strtotime(@$hisdelist->date)),date('Y-m-d'));
                $noofdayscount = $this->ecm_db_model->enabledcategory(1487);
            }
            $to_day = date('Y-m-d', strtotime("+15days"));
            if ($bgo == 0 || @$listli->status == 679) {
                $fdt = $listli->date;
            } else {
                $fdt = $listname[$bgo - 1]->date;
            }
            $tr = "";
            if (@$listli->status == 679 || @$listli->status == 720) {
                $tr = "-";
                $dt = $this->ecm_db_model->getnoofcompleteddaysfuture(@$listli->date, $to_day);
            } else {
                $dt = $this->ecm_db_model->getnoofcompleteddaysfuture(@$listli->date, $to_day);
                // print_r($dt) ;
                // echo @$dt[$noofdayscount-1]['date'];
                // $tr=date('d-m-Y',strtotime(@$dt[$noofdayscount-1]['date'])); 
                $tr = date('d-m-Y', strtotime(@$dt[$noofdayscount - 1]['date']));
            }
          
            $pl_ite_tem=@$planningdata->repeatid;
             if($pl_ite_tem>$pl_ite){
                $pl_ite= $pl_ite_tem;
            }

            $show_date=date('d-m-Y H:i:s', strtotime(@$listli->date));
            $kpidays ="";
            $time='';
            $status = @$listli->status;  $kpiCOUNT=0;
            $arr=array();
          
            if($status==681){
                $arr= array(50,51,52);
            }else if($status==710){
                $arr= array(55,56,57,58); 
            }else{
                if(!isset($timestamp[$listli->repeatid])){
                    $timestamp[$listli->repeatid]=date('Y-m-d', strtotime($listli->date));
                }
            }
            if($prevlineitemnon[$listli->repeatid]==947 || $prevlineitemnon[$listli->repeatid]==718){
                $arr=array(51);
            }
            if($prevlineitemnon[$listli->repeatid]==708 || $prevlineitemnon[$listli->repeatid]==1913 || $prevlineitemnon[$listli->repeatid]==719){
                $arr=array(53,55);
            }
            if($prevlineitemnon[$listli->repeatid]==717 ){
                $arr=array(50);
            }
         
            if (($status == 681 || $status == 710) && $listli->lineitemno == '') {
                $status = "PENDING";
                $timee = "";  $show_date="";
                 $time = $this->target_date_tab($requestno,  $arr);
                $kpidays = date('d-m-Y', strtotime($this->associatemodel->kpidays( $timestamp[$listli->repeatid], $time)));
                         $t0=date('Y-m-d', strtotime($listli->date));
                         $kpiCOUNT =$this->associateModel->kpidates($timestamp[$listli->repeatid],   $t0);
                         if($prevlineitemnon[$listli->repeatid]==707 || $prevlineitemnon[$listli->repeatid]==716){
                            $kpidays = date('d-m-Y', strtotime($this->associatemodel->kpidays( $timestamp[$listli->repeatid], '2')));   
                            $time =2;
                        }
            } else {
                $status = $this->ecm_db_model->getSelectionValue(@$listli->lineitemno);
                if($listli->status!=679){
                    $time = $this->target_date_tab($requestno,  $arr);
                    $kpidays = date('d-m-Y', strtotime($this->associatemodel->kpidays( $timestamp[$listli->repeatid], $time))); 
                }
                if($prevlineitemnon[$listli->repeatid]==707 || $prevlineitemnon[$listli->repeatid]==716){
                    $kpidays = date('d-m-Y', strtotime($this->associatemodel->kpidays( $timestamp[$listli->repeatid], '2')));   
                    $time =2;
                }
                $plan_date = date('Y-m-d', strtotime($listli->date));
                // $timestamp[$listli->repeatid]=$plan_date;0
                $kpiCOUNT =$this->associatemodel->kpidates($timestamp[$listli->repeatid], $plan_date );
                $timestamp[$listli->repeatid]=$plan_date;
            }
           
           if( @$listli->lineitemno =='947'){
            @$kpiCOUNT='';
           }
           if(empty( @$listli->lineitemno) ){
            @$kpiCOUNT='';
           }
            //  $trdts = $this->target_date_tab($requestno, $arr);
            //   $tr = date('d-m-Y', strtotime($this->associatemodel->kpidays(date('Y-m-d', strtotime(@$listli->date)), $trdts)));
             $noofdays = $this->ecm_db_model->getnoofcompleteddays(date('Y-m-d', strtotime(@$fdt)), date('Y-m-d', strtotime(@$listli->date)));
             $nav_tools['planningmehis'] .= "<tr><td>" . $this->ecm_db_model->getSelectionValue(@$listli->status) . "</td>
             <!--<td>" . $this->ecm_db_model->getSelectionValue(@$listli->userstatus) . "</td>-->
             <td><input type='hidden' id='hiditemgr' name='hiditemgr[]' value='" . @$listli->hid . "' />
             <input type='hidden' id='repeatidge' name='repeatidge[]' value='" . @$listli->repeatid . "' />
             <input type='hidden' id='repeatidlineitemno' name='repeatidlineitemno[]' value='" . @$listli->lineitemno . "' />
             " . $this->ecm_db_model->getSelectionValue(@$listli->lineitemno) ."</td>
             <td>" . @$cmt . "</td>
             <td>" . @$dattachment . "</td>
             <td>" . $this->employeedetails->getName(@$listli->associate) . "</td>
             <td>Iteration - " . @$listli->repeatid . "</td>
                
             <td>" . date('d-m-Y H:i:s', strtotime(@$listli->date)) . "</td><td>" . @$kpidays . "</td><td>" .@$time . "</td><td>" . @$kpiCOUNT. "</td><td>" . @$rfd . "</td></tr>";
 $bgo++;
 $prevlineitemnon[$listli->repeatid]=@$listli->lineitemno;
        }
        $getpotextdetails = $this->ecm_db_model->getpotextdetails($requestno);
    
        if(count($getpotextdetails)>0){
            foreach ($getpotextdetails as $getpotextd) {
                $nav_tools['getpotextdetailsdata'] = "<tr>
     
       
                <td>" . @$getpotextd->potext . "</td>
                <td><a href='" . base_url() . "index.php/ecm/ecmdwn2/" .@$getpotextd->attachment . "'>Attachment</a></td>
            </tr>";
            }
        }

        $nav_tools['planningmehisiar'] = "";

        $listname = $this->ecm_db_model->gethistoryplanning('956', $requestno); //print_r($listname);
        foreach ($listname as $listli) {
            $rfd = "";
            $rfdtr = "";

            $listnamebg = $this->ecm_db_model->gethistoryplanning('956', $requestno, $listli->repeatid); //print_r($listname);
            foreach ($listnamebg as $listnamebgli)
                ;

            $nav_tools['planningmehisiar'] .= "<tr>
                        <!--<td>" . $this->ecm_db_model->getSelectionValue(@$listli->status) . "</td>-->
                        <td>IAR Created</td>
                        <td>" . $this->employeedetails->getName(@$listli->associate) . "</td>
                        <td>Iteration - " . @$listli->repeatid . "</td>
                        <td>" . date('d-m-Y H:i:s', strtotime(@$listli->date)) . "</td><td></td><td></td><td></td><td></td></tr>";

            $listnamebg = $this->ecm_db_model->gethistoryplanning('956', $requestno, $listli->repeatid); //print_r($listname);
            foreach ($listnamebg as $listnamebgli)
                ;

            $nav_tools['planningmehisiar'] .= "<tr>
                        <!--<td>" . $this->ecm_db_model->getSelectionValue(@$listli->status) . "</td>-->
                        <td>SEND FOR IAR PROCESS</td>
                        <td>" . $this->employeedetails->getName(@$listli->lineitemno) . "</td>
                        <td>Iteration - " . @$listli->repeatid . "</td>
                        <td>" . date('d-m-Y H:i:s', strtotime(@$listli->attachment)) . "</td><td></td><td></td><td></td><td></td></tr>";

            $listnamebgt = $this->ecm_db_model->getiarlist($requestno, '959', $listli->repeatid); //print_r($listname);
            foreach ($listnamebgt as $listnamebgtli) {
                $nav_tools['planningmehisiar'] .= "<tr>
                        <!--<td>" . $this->ecm_db_model->getSelectionValue(@$listli->status) . "</td>-->
                        <td>REPLY FROM IAR PROCESS</td>
                        <td>" . $this->employeedetails->getName(@$listnamebgtli->header) . "</td>
                        <td>Iteration - " . @$listnamebgtli->itemcategory . "</td>
                        <td>" . date('d-m-Y H:i:s', strtotime(@$listnamebgtli->mefaidesignerforwardeddate)) . "</td><td></td><td></td><td></td><td></td></tr>";

            }

            $listnamebgde = $this->ecm_db_model->gethistoryplanning('965', $requestno, $listli->repeatid); //print_r($listname);
            foreach ($listnamebgde as $listnamebgdeli)
                ; //print_r($listnamebgde);
            if (!empty($listnamebgde) && $listnamebgdeli->repeatid == $listli->repeatid) {
                $rfd = @$listnamebgdeli->rfd;



                $to_day = date('Y-m-d', strtotime("+25days"));
                $dt = $this->ecm_db_model->getnoofcompleteddaysfuture(date('Y-m-d', strtotime(@$listnamebgdeli->lineitemno)), $to_day);
                $tr = date('d-m-Y', strtotime(@$dt[14]['date']));

                $rfdtr = $this->ecm_db_model->getnoofcompleteddays(date('Y-m-d', strtotime(@$listnamebgdeli->lineitemno)), date('Y-m-d', strtotime(@$listnamebgdeli->date)));
                $nav_tools['planningmehisiar'] .= "<tr>
                        <!--<td>" . $this->ecm_db_model->getSelectionValue(@$listli->status) . "</td>-->
                        <td>COMPLETED</td>
                        <td>" . $this->employeedetails->getName(@$listnamebgdeli->associate) . "</td>
                        <td>Iteration - " . @$listnamebgdeli->repeatid . "</td>
                        <td>" . date('d-m-Y H:i:s', strtotime(@$listnamebgdeli->date)) . "</td><td>" . @$tr . "</td><td>15</td><td>" . @$rfdtr . "</td><td>" . @$rfd . "</td></tr>";
            }
        }


        $activetypeecadfr = "<option value=''>--Select--</option>";
        $activetypeecadfr1 = $this->ecm_db_model->emp_randdfactorymailmaster();
        foreach ($activetypeecadfr1 as $i) {
            $seleds = ""; //if(@$ecadreviewn->rcomittee==$i->subtype){ $seleds="selected"; }
            $activetypeecadfr .= "<option value='" . $i->empcode . "' " . @$seleds . " title='" . $i->empcode . "'>" . $i->empcode . "--" . $i->empname . "</option>";
        }
        $nav_tools['activetypeecadfr'] = $activetypeecadfr;


        $endusername = $activetypeecadfr;
        $nav_tools['enduser'] = "";
        $getitemList = $this->ecm_db_model->getinitemlist10($requestno, '1,2', 'ivimpact2', '776'); //print_r($getitemList);
        foreach ($getitemList as $itemList) {

            //$faipart=str_replace("value='".$itemList->faitype."'","selected value='".$itemList->faitype."'",$faipart);


            $nav_tools['enduser'] .= "<tr style='height:45px;'>
                                     
                                      <td style='width:12%;'><input type='hidden' id='enditemno' name='enditemno[]' value='" . $itemList->itemno . "' />
                                    <br/><img src='" . base_url() . "public/images/onebit_31.png' class='cursor_pointer'  width='15' height='15' 
                                        onclick='return ecmendhidedata(" . $itemList->itemno . ",2);'/>"
                . $this->ecm_db_model->getSelectionValue($itemList->header) . "</td>
                                     <td style='width:12%;'>" . $this->ecm_db_model->getSelectionValue($itemList->itemcategory) . "</td>
                                     <td style='width:12%;'>" . $itemList->docno . "</td>
                                     <td onclick='return getHistory(" . $t1 . ",1)' onMouseLeave='return hidegetHistory(" . $t1 . ",1)'  style='style='width:20%;'>
                                     " . substr($this->utilities->getecmShortText($itemList->docno), 0, 19) . $dots1 . "
                                     </td>
                                     <td style='width:6%;'>" . $this->ecm_db_model->getSelectionValue($itemList->revno) . "</td>
                                     
                                     <td onclick='return getHistory(" . $t1 . ",4)' onMouseLeave='return hidegetHistory(" . $t1 . ",4)' style='width:16%;'>
                                         " . substr($this->ecm_db_model->getSelectionValue($itemList->implementation), 0, 19) . $dots4 . "
                                     <!--<input type='hidden' id='inviewofitemno' name='inviewofitemno[]' value='" . $itemList->itemno . "' />-->
                                     </td>
                                     <td>" . $itemList->modified . "</td>
                                     <td><textarea id='endusercomment' name='endusercomment[]' style='width :105px; height:35px;'></textarea></td>
                                     <td ><select class='endusermd' id='endusername' name='endusername" . $itemList->itemno . "[]' multiple style='width :200px;'>" . $endusername . "</select><br/></td>
                                     </tr>";
            $gh = 0;
            $getitemList = $this->ecm_db_model->getendusersubitemlist($requestno, $itemList->itemno);
            if (!empty($getitemList)) {
                $dataenduser = "<table border='1' id='borderhide' class='endhide" . $itemList->itemno . "' cellspacing='0' 
                                style=' width : 100%; font-size: 12px;'><tr>
                                <th>Change Details In Brief</th>
                                <th>End User Confirmation</th>
                                <th>Justification/Remarks</th>
                                <th>Name</th>
                                <th>Type</th>
                                <th>Date & Time</th>
                                <th>Target Date</th>
                                <th>Target No of Days</th>
                                <th>No of days Taken</th>
                                <th>Reason for Delay</th></tr>";
                //print_r($getitemList);
                foreach ($getitemList as $itemListnew) {
                    $gh++;
                    $c = explode('|', $itemListnew->comment);
                    $vrs = "";
                    $vrs1 = "";
                    $trdts = "0";
                    $noofdays = 0;
                    $tr = "-";
                    if ($itemListnew->comment == 'END USER CONFIRMATION') {
                        $getitemgrList = $this->ecm_db_model->endcmtrev($requestno, @$getitemList[@$gh]->lineitemno, 726, @$itemListnew->repeatid);
                        foreach ($getitemgrList as $getitemgr)
                            ;
                        $c = explode('|', @$getitemgr->comment);
                        $vrs = @$c[0];
                        $date = "";
                        $date = @$itemListnew->date;

                        $to_day = date('Y-m-d', strtotime("+7days"));
                        $dt = $this->ecm_db_model->getnoofcompleteddaysfuture(@$itemListnew->date, $to_day);
                        $posteddate = @$itemListnew->date;

                    } else {
                        $tr = date('d-m-Y', strtotime(@$dt[1]['date']));
                        $vrs = '';
                        $vrs1 = @$c[1];
                        $trdts = 2;
                        $noofdays = $this->ecm_db_model->getnoofcompleteddays(date('Y-m-d', strtotime(@$date)), date('Y-m-d', strtotime(@$itemListnew->date)));
                        if (!empty($posteddate)) {
                            $trdts = $this->target_date_tab($itemListnew->requestno, array(31));
                            if ($trdts > 0) {
                                $tr = date('d-m-Y', strtotime($this->associatemodel->kpidays(date('Y-m-d', strtotime($posteddate)), $trdts)));
                                //  echo $this->db->last_query();
                            } else {
                                $trdts = 2;
                            }
                        }
                    }
                    //gettargetdisplay
                    $dataenduser .= "<tr>     <td>" . @$vrs . "</td>
                                            <td>" . $this->ecm_db_model->getSelectionValue($itemListnew->userstatus) . "</td>
                                            <td>" . $this->ecm_db_model->getSelectionValue($itemListnew->reviewid) . "<br/><b>" . @$vrs1 . "</b></td>
                                            <td>" . $this->employeedetails->getName($itemListnew->associate) . "</td>
                                            <td>" . $itemListnew->repeatid . "</td>
                                            <td>" . date('d-m-Y H:i:s', strtotime($itemListnew->date)) . "</td>
                                            <td>" . @$tr . "</td>
                                            <td>" . @$trdts . "</td>
                                            <td>" . @$noofdays . "</td>
                                            <td>" . $itemListnew->rfd . "</td>    
                            </tr>";
                }
                $dataenduser .= "</table>";
                $nav_tools['enduser'] .= "<tr class='endhide" . $itemList->itemno . "'><td colspan='14' style='border:none;'>" . $dataenduser . "</td></tr>";
            }
        }

        $nav_tools['pdfrequest'] = "";
        $pdfline = 1;
        $getitemList = $this->ecm_db_model->getinitemlist10($requestno, '1,2', 'ivimpact6', '776'); //print_r($getitemList);
        foreach ($getitemList as $itemList) {

            //$faipart=str_replace("value='".$itemList->faitype."'","selected value='".$itemList->faitype."'",$faipart);


            $nav_tools['pdfrequest'] .= "<tr style='height:45px;'>
                                     
                                      <td style='width:12%;'>
                                    <input type='checkbox' id='checkpdf' name='checkpdf" . $pdfline . "' />  
                                    <input type='hidden' id='pdfitemno' name='pdfitemno[]' value='" . $itemList->itemno . "' />"
                . $this->ecm_db_model->getSelectionValue($itemList->header) . "
                                      <img src='" . base_url() . "public/images/onebit_31.png' class='cursor_pointer'  width='15' height='15' 
                                        onclick='return ecmpdfhidedata(" . $itemList->itemno . ");'/></td>
                                     <td style='width:12%;'>" . $this->ecm_db_model->getSelectionValue($itemList->itemcategory) . "</td>
                                     <td style='width:12%;'>" . $itemList->docno . "</td>
                                     <td   style='style='width:20%;'>
                                     " . $this->utilities->getecmShortText($itemList->docno) . "
                                     </td>
                                     <td style='width:6%;'>" . $this->ecm_db_model->getSelectionValue($itemList->revno) . "</td>
                                     
                                     <td  style='width:16%;'>
                                         " . $this->ecm_db_model->getSelectionValue($itemList->implementation) . "
                                     <!--<input type='hidden' id='inviewofitemno' name='inviewofitemno[]' value='" . $itemList->itemno . "' />-->
                                     </td>
                                     <td><textarea id='pdfusercomment' name='pdfusercomment[]' style='width :105px; height:35px;'></textarea></td>
                                     <td><input type='file' size='5' id='prodfile" . $pdfline . "' name='prodfile" . $pdfline . "' /></td>
                                     <td ><select id='pdfusername' name='pdfusername" . $itemList->itemno . "[]' multiple style='width:250px;'>" . $endusername . "</select><br/></td>
                                     </tr>";
            $pdfline++;

            $gh = 0;
            $dataenduser = "";
            $getitemList = $this->ecm_db_model->getprodusersubitemlist($requestno, $itemList->itemno);
            // echo $this->db->last_query();
            if (!empty($getitemList)) {
                $dataenduser = "<table border='1' id='borderhide' class='endhide" . $itemList->itemno . "' cellspacing='0' 
                                style=' width : 100%; font-size: 12px;'><tr>
                                <th>Change Details In Brief</th>
                                <th>Attachment</th>
                                <th>Justification/Remarks</th>
                                <th>Attachment</th>
                                <th>Name</th>
                                <th>Type</th>
                                <th>Date & Time</th>
                                <th>Target Date</th>
                                <th>Target No of Days</th>
                                <th>No of days Taken</th>
                                <th>Reason for Delay</th></tr>";
                //print_r($getitemList);
                foreach ($getitemList as $itemListnew) {
                    $gh++;
                    $c = explode('|', $itemListnew->comment);
                    $vrs = "";
                    $vrs1 = "";
                    $vrs2 = "";
                    $attachment2 = "";
                    $trdts = "0";
                    $noofdays = 0;
                    $tr = "-";
                    if ($itemListnew->comment == 'PRODCUTION FEEDBACK CONFIRMATION') {
                        $getitemgrList = $this->ecm_db_model->endcmtrev($requestno, @$getitemList[@$gh]->lineitemno, 1516, $itemListnew->repeatid);
                        foreach ($getitemgrList as $getitemgr)
                            ;
                        $c = explode('|', @$getitemgr->comment);
                        $vrs = @$c[0];
                        $date = "";
                        $date = @$itemListnew->date;

                        $to_day = date('Y-m-d', strtotime("+7days"));
                        $dt = $this->ecm_db_model->getnoofcompleteddaysfuture(@$itemListnew->date, $to_day);
                        if (!empty($itemListnew->attachment)) {
                            $attachment = "<a href='" . base_url() . "index.php/inbox/ecminbox/attachmentdwn/" . $itemListnew->attachment . "'>Attachment</a>";
                        }
                        $dtsr_postedpated = @$itemListnew->date;
                    } else {
                        $to_day = date('Y-m-d', strtotime("+2days"));
                        $dt = $this->ecm_db_model->getnoofcompleteddaysfuture(@$itemListnew->date, $to_day);
                        $tr = date('d-m-Y', strtotime(@$dt[1]['date']));
                        $vrs = '';
                        $vrs1 = @$c[1];
                        $trdts = $this->target_date_tab($itemListnew->requestno, array(13,14,15));
                        if ($trdts > 0) {
                            $tr = date('d-m-Y', strtotime($this->associatemodel->kpidays(date('Y-m-d', strtotime($itemListnew->date)), $trdts)));
                        } else {
                            $trdts = 2;
                            $tr = date('d-m-Y', strtotime(@$dt[1]['date']));
                        }
                        $vrs2 = @$c[2];
                        $noofdays = $this->ecm_db_model->getnoofcompleteddays(date('Y-m-d', strtotime(@$date)), date('Y-m-d', strtotime(@$itemListnew->date)));
                        $attachment = "";
                    }
                    if (!empty($vrs2)) {
                        $attachment2 = "<a href='" . base_url() . "index.php/inbox/ecminbox/attachmentdwn/" . @$vrs2 . "'>Attachment</a>";
                    }

                    $dataenduser .= "<tr>     <td>" . @$vrs . "</td>
                                            <td>" . @$attachment . "</td>
                                            <td>" . @$vrs1 . "</td>
                                            <td>" . @$attachment2 . "</td>
                                            <td>" . $this->employeedetails->getName($itemListnew->associate) . "</td>
                                            <td>" . $itemListnew->repeatid . "</td>
                                            <td>" . date('d-m-Y H:i:s', strtotime($itemListnew->date)) . "</td>
                                            <td>" . @$tr . "</td>
                                            <td>" . @$trdts . "</td>
                                            <td>" . @$noofdays . "</td>
                                            <td>" . $itemListnew->rfd . "</td>    
                            </tr>";
                }
                $dataenduser .= "</table>";
                $nav_tools['pdfrequest'] .= "<tr class='pdfhide" . $itemList->itemno . "'><td colspan='14' style='border:none;'>" . $dataenduser . "</td></tr>";
            }
        }

        $nav_tools['inviewimplement'] = "";
        $getitemList = $this->ecm_db_model->getinitemlist10($requestno, '1,2', 'ivimpact3', '776'); //print_r($getitemList);
        foreach ($getitemList as $itemList) {

            //$faipart=str_replace("value='".$itemList->faitype."'","selected value='".$itemList->faitype."'",$faipart);


            $nav_tools['inviewimplement'] .= "<tr style='height:45px;'>
                                     
                                      <td style='width:12%;'><input type='hidden' id='inviewitemno' name='inviewitemno[]' value='" . $itemList->itemno . "' />
                                    <br/><img src='" . base_url() . "public/images/onebit_31.png' class='cursor_pointer'  width='15' height='15' 
                                        onclick='return ecmivoihidedata(" . $itemList->itemno . ",2);'/>"
                . $this->ecm_db_model->getSelectionValue($itemList->header) . "</td>
                                     <td style='width:12%;'>" . $this->ecm_db_model->getSelectionValue($itemList->itemcategory) . "</td>
                                     <td style='width:12%;'>" . $itemList->docno . "</td>
                                     <td onclick='return getHistory(" . $t1 . ",1)' onMouseLeave='return hidegetHistory(" . $t1 . ",1)'  style='style='width:20%;'>
                                     " . substr($this->utilities->getecmShortText($itemList->docno), 0, 19) . $dots1 . "
                                     </td>
                                     <td style='width:6%;'>" . $this->ecm_db_model->getSelectionValue($itemList->revno) . "</td>
                                     
                                     <td onclick='return getHistory(" . $t1 . ",4)' onMouseLeave='return hidegetHistory(" . $t1 . ",4)' style='width:16%;'>
                                         " . substr($this->ecm_db_model->getSelectionValue($itemList->implementation), 0, 19) . $dots4 . "
                                     
                                     </td>
                                     <td>" . $itemList->modified . "</td>
                                     <td>
    <!--
        <select id='inviewdept' name='inviewdept" . $itemList->itemno . "[]' multiple>" . $inviewofdept . "</select>-->
                                     <select class='inviewmd' id='inviewdept' name='inviewdept[]' >" . $inviewofdept . "</select><br/>
                                         <textarea id='iniv_commentt' name='iniv_commentt[]' style='width :105px; height:35px;' ></textarea></td>
                                     </tr>";

            $getitemList = $this->ecm_db_model->getivoisubitemlist($requestno, $itemList->itemno);
            if (!empty($getitemList)) {
                $dataenduser = "<table border='1' id='borderhide' class='ivoihide" . $itemList->itemno . "' cellspacing='0' 
                            style=' width : 100%; font-size: 12px;'>
                            <tr>
                                        <th>Effective From Serial No Of System/<br/>Sub-System/Module</th>
                                        <th>Dept</th>
                                        <th>Name</th>
                                        <th>Assembly/Wiring/Testing Compatibility<br/> for Existing product</th>
                                        <th>Remarks</th>
                                        <th>Type</th>
                                        <th>Planning Date</th>
                                        <th>Date & Time</th>
                            </tr>";
                //$getitemList=$this->ecm_db_model->getendusersubitemlist($requestno,$itemList->itemno); //print_r($getitemList);
                foreach ($getitemList as $itemListnew) {
                    $c = explode('|', $itemListnew->comment);
                    $compatible = $this->ecm_db_model->getSelectionValue($itemListnew->userstatus);
                    if ($this->employeedetails->getDeptcode($itemListnew->associate) == '1106') {
                        $compatible = "";
                    }
                    if ($this->employeedetails->getDeptcode($itemListnew->associate) == '1108') {
                        $c[0] = "";
                    }
                    $depdis = "";
                    if ($itemListnew->status == '732') {
                        $depdis = $this->employeedetails->getDeptName($itemListnew->reviewid);
                    } else {
                        $depdis = $this->employeedetails->getDept($itemListnew->associate);
                    }
                    $dataenduser .= "<tr>     <td>" . @$c[0] . "</td>
                                        <!--<td>" . @$c[1] . "</td>-->
                                        <td>" . @$depdis . "</td>
                                        <td>" . $this->employeedetails->getName($itemListnew->associate) . "</td>
                                        <td>" . @$compatible . "</td>
                                        <td>" . @$c[1] . "</td>
                                        <td>" . $itemListnew->repeatid . "</td>
                                        <td>" . $itemListnew->attachment . "</td>
                                        <td>" . date('d-m-Y H:i:s', strtotime($itemListnew->date)) . "</td>
                        </tr>";
                }
                $dataenduser .= "</table>";
                $nav_tools['inviewimplement'] .= "<tr class='ivoihide" . $itemList->itemno . "'><td colspan='14' style='border:none;'>" . $dataenduser . "</td></tr>";
            }
        }

        $desclearance = "";
        $getitemList = $this->ecm_db_model->gethistoryplanning('409,524', $requestno); //print_r($getitemList);
        if (!empty($getitemList)) {
            $desclearance = "<br/><table border='1' id='borderhide' class='endhide" . @$itemList->itemno . "' cellspacing='0' 
                                style=' width : 100%; font-size: 12px;'>
                                <!--table-layout:fixed;margin:auto;-->
                                <thead  style=' background-color: #E6E6FA; font-weight: bold;'>
                                <!--display:table;width:calc(100% - 18px);-->
                                <tr>
                                <th>Designer Conclusion</th>
                                <th>Hold up to Date</th>
                                <th>Remarks</th>
                                <th>Documents To Be Checked and Approved By<br> by</th>
                                <!--<th>Forward for <br>HOD approval</th>-->
                                <th>Attachment</th>
                                <th>Dept</th>
                                <th>Name</th>
                                <th>Date & Time</th>
                                <th>Iteration</th>
                                <th>Target Date</th>
                                <th>Target No of Days</th>
                                <th>No of days Taken</th>
                                <th>Reason for Delay</th>
                                </tr></thead><tbody>";
            // style="height:300px;overflow:auto;overflow-x:hidden;display:block;width:100%;"
            //print_r($getitemList);
            foreach ($getitemList as $itemListnew) {
                $h1 = $this->getApprovalby($itemListnew->reviewid);
                $h2 = "-";
                $h3 = "-";
             
                if ($itemListnew->lineitemno == '1') {
                    $h2 = "YES";
                } elseif ($itemListnew->lineitemno != '1' && $itemListnew->lineitemno != '') {
                    $h3 = $itemListnew->lineitemno;
                }
                $dattachment = "";
                if (!empty($itemListnew->attachment)) {
                    $dattachment = "<a href='" . base_url() . "index.php/inbox/ecminbox/attachmentdwn/" . @$itemListnew->attachment . "'>Attachment</a>";
                }
                //$nav_tools['checkpoints']="<a href='".base_url()."index.php/inbox/ecminbox/attachmentdwn/".@$ecadreviewn->checkpoints."'>Attachment</a>";
                $dcode = $this->employeedetails->getDeptCode($itemListnew->associate);
                if ($dcode == 1211) {
                    $noofdayscount = $this->ecm_db_model->enabledcategory(1494);
                } else {
                    $noofdayscount = $this->ecm_db_model->enabledcategory(1492);
                }

                $to_day = date('Y-m-d', strtotime("+15days"));
                if (@$itemListnew->status == 409) {
                    $noofdayscount = "";
                    $tr = "-";
                    $dt = $this->ecm_db_model->getnoofcompleteddaysfuture(@$itemListnew->date, $to_day);
                    $dtsr_postedpated = @$itemListnew->date;
                } else {
                    $tr = date('d-m-Y', strtotime(@$dt[$noofdayscount - 1]['date']));
                    if (!empty($dtsr_postedpated)) {
                        if ($this->employeedetails->getDeptCode($itemListnew->associate) == '1211') {
                            $add = array(5);
                            $data_show = 1;
                        } else {
                            $add = array(4);
                            $data_show = 2;
                        }
                        $trdts = $this->target_date_tab($itemListnew->requestno, $add);
                        // echo $this->db->last_query();

                        // echo  $trdts;exit;
                        if ($trdts > 0) {
                            $tr = date('d-m-Y', strtotime($this->associatemodel->kpidays(date('Y-m-d', strtotime($dtsr_postedpated)), $trdts)));
                            $noofdayscount = $trdts;
                        } 

                    }
                }

                $desclearance .= "<tr'>     
                                            <td>" . $this->ecm_db_model->getSelectionValue($itemListnew->userstatus) . "</td>
                                            <td>" . $h3 . "</td>
                                            <td>" . $itemListnew->comment . "</td>
                                            <td>" . $h1 . "</td>
                                            <!--<td>" . $h2 . "</td>-->
                                            <td>" . $dattachment . "</td>    
                                            <td>" . $this->employeedetails->getDept($itemListnew->associate) . "</td>
                                            <td>" . $this->employeedetails->getName($itemListnew->associate) . "</td>
                                            <td>" . date('d-m-Y H:i:s', strtotime($itemListnew->date)) . "</td>
                                            <td>" . @$itemListnew->repeatid . "</td>
                                            <td>" . @$tr . "</td>
                                            <td>" . @$noofdayscount . "</td>
                                            <td>" . @$itemListnew->noofdays . "</td>
                                            <td>" . @$itemListnew->rfd . "</td>    
                            </tr>";

            }
            $desclearance .= "</tbody></table>";

        }

        $desdatecaliculation = "";
        $tot = 0;
        $getitemListcl = $this->ecm_db_model->gethistoryplanning('409', $requestno); //print_r($getitemList);
        if (!empty($getitemListcl)) {
            $desdatecaliculation .= "<br/><br/><table border='1' id='borderhide' class='' cellspacing='0' 
                style=' width : 100%; font-size: 12px;'><thead><tr><th>Start Date</th><th>Iteration</th><th>End Date</th><th>No Of Days</th></tr></thead>";
            foreach ($getitemListcl as $getitemListclas) {
                $ldate = array();
                $userstatus = array();
                $startdate = $getitemListclas->date;
                $getabListcl = $this->ecm_db_model->gettargetdisplay(@$requestno, @$getitemListclas->repeatid, '524');
                foreach ($getabListcl as $getabcListcl) {
                    if ($getabcListcl->userstatus == '0') {
                        array_push($ldate, date('Y-m-d'));
                    } else {
                        array_push($ldate, $getabcListcl->date);
                    }
                }
                sort($ldate);
                $finaldated = @$ldate[sizeof($ldate) - 1];
                $noofdifdays = $this->ecm_db_model->getnoofcompleteddays(date('Y-m-d', strtotime(@$getitemListclas->date)), date('Y-m-d', strtotime(@$finaldated)));

                if ($getitemListclas->repeatid > 1 && @$startdate < @$finaldatedpre && @$finaldatedpre > @$finaldated) {
                    $noofdifdays = 0;
                } elseif ($getitemListclas->repeatid > 1 && $startdate < @$finaldatedpre && $finaldated > @$finaldatedpre) {
                    $noofdifdays = ($this->ecm_db_model->getnoofcompleteddays(date('Y-m-d', strtotime(@$getitemListclas->date)), date('Y-m-d', strtotime(@$finaldated)))
                        - $this->ecm_db_model->getnoofcompleteddays(date('Y-m-d', strtotime(@$finaldatedpre)), date('Y-m-d', strtotime(@$startdate))));
                }
                $finaldatedpre = $finaldated;
                $desdatecaliculation .= "<tr'>     
                                            <td>" . date('d-m-Y H:i:s', strtotime($getitemListclas->date)) . "</td>
                                            <td>" . @$getitemListclas->repeatid . "</td>
                                            <td>" . date('d-m-Y H:i:s', strtotime(@$finaldated)) . "</td>
                                            <td>" . @$noofdifdays . "</td>
                            </tr>";
                $tot = @$tot + @$noofdifdays;
            }
            $desdatecaliculation .= "<tr><td Colspan='3'><b>Total :</b></td><td>" . @$tot . "</td></tr></table>";
        }

        $nav_tools['desclearance'] = $desclearance . $desdatecaliculation;

        $docnewdtsr = "";
        $dtscdate = $this->ecm_db_model->getdtsrenable($requestno);
        $noofdays = $this->ecm_db_model->getnoofcompleteddays(date('Y-m-d', strtotime(@$dtscdate)), date('Y-m-d'));
        $noofdayscount = $this->ecm_db_model->enabledcategory(1493);

        if (@$noofdays > @$noofdayscount) {
            $docnewdtsr .= "Reason For Delay 
                                      <textarea  id='rfddtsr' name='rfddtsr' style='width :105px; height:35px;' ></textarea>";
        }
        $nav_tools['docnewdtsr'] = @$docnewdtsr;


        $nav_tools['closingdata'] = "";
        $closing_cmnts = '';

        $listname = $this->ecm_db_model->gethistoryplanning("'415','2052','2053'", $requestno); //print_r($listname);
        foreach ($listname as $listli) {
            if (@$listli->desc_in == 18) {
                @$listli->desc_in = "Yes";
                $closing_cmnts = @$listli->desc_in;
            } else if (@$listli->desc_in == 19) {
                @$listli->desc_in = "No";
                if ($listli->des_in_cmnt != '') {
                    $closing_cmnts = @$listli->desc_in . ',' . @$listli->des_in_cmnt;
                } else {
                    $closing_cmnts = @$listli->desc_in;
                }
            }
            $nav_tools['closingdata'] .= "<tr>
                        <td>" . $this->employeedetails->getDept(@$listli->associate) . "</td>
                        <td>" . $this->employeedetails->getName(@$listli->associate) . "</td>
                        <td>" . @$listli->comment . "</td>
                        <td>" . @$listli->rfd . "</td>
                        <td>" . date('d-m-Y H:i:s', strtotime(@$listli->date)) . "</td> <td>" . $closing_cmnts . "</td></tr>";
        }


        $reviewoc = "<option value=''>--SELECT--</option>";
        $reviewoc1 = $this->ecm_db_model->category(494);
        foreach ($reviewoc1 as $i) {
            $seleds = ""; //if(@$ecadreviewn->reviewoutcome==$i->main){ $seleds="selected"; }
            $reviewoc .= "<option value='" . $i->main . "' " . @$seleds . ">" . $i->category . "</option>";
        }
        $nav_tools['reviewoc'] = $reviewoc;


        $activetypeecad = "<option value=''>--SELECT--</option>";
        $activetypeecad1 = $this->ecm_db_model->category(403);
        foreach ($activetypeecad1 as $i) {
            $seleds = ""; //if(@$ecadreviewn->rcomittee==$i->subtype){ $seleds="selected"; }
            $activetypeecad .= "<option value='" . $i->subtype . "' " . @$seleds . " >" . $i->category . "</option>";
        }
        $nav_tools['activetypeecad'] = $activetypeecad;

        $plan_mtpl = "<option value=''>--SELECT--</option>";
        $plan_mtpl1 = $this->ecm_db_model->category(666);
        foreach ($plan_mtpl1 as $i) {
            $seleds = ""; //if(@$ecadreviewn->rcomittee==$i->subtype){ $seleds="selected"; }
            $plan_mtpl .= "<option value='" . $i->subtype . "' " . @$seleds . " >" . $i->category . "</option>";
        }
        $nav_tools['plan_mtpl'] = $plan_mtpl;


        //emp_randdmailmaster
        $mech = $this->target_date_tab($requestno, array(5));
        $ele = $this->target_date_tab($requestno, array(4));
        if ($mech > 0 && $ele > 0) {
            $cond = "";
        } else if ($mech > 0) {
            $cond = "and department=1211";
        } else {
            $cond = " and department !=1211";
        }
        $meactivetypenew = "<option value=''>--SELECT--</option>";
        //$meactivetypenew.="<option value='777777'>NOT REQUIRED</option>";
        $meactivetypenew1 = $this->ecm_db_model->emp_randdmailmaster_new($cond);
        //  echo $this->db->last_query();
        foreach ($meactivetypenew1 as $i) {
            $meactivetypenew .= "<option value='" . $i->empcode . "' >" . $i->empname . "</option>";
        }
        $nav_tools['meactivetypenew'] = $meactivetypenew;

        $activetypeecadnew = "<option value=''>--SELECT--</option>";
        $activetypeecadnew1 = $this->ecm_db_model->category(1024);
        //  echo $this->db->last_query();
        foreach ($activetypeecadnew1 as $i) {
            $seleds = ""; //if(@$ecadreviewn->rcomittee==$i->subtype){ $seleds="selected"; }
            $activetypeecadnew .= "<option value='" . $i->subtype . "' " . @$seleds . " >" . $i->category . "</option>";
        }
        $nav_tools['activetypeecadnew'] = $meactivetypenew;


        $activetypeecadmech = "<option value=''>--SELECT--</option>";
        $activetypeecadmech1 = $this->ecm_db_model->category(862);
        foreach ($activetypeecadmech1 as $i) {
            $seleds = ""; //if(@$ecadreviewn->rcomittee==$i->subtype){ $seleds="selected"; }
            $activetypeecadmech .= "<option value='" . $i->subtype . "' " . @$seleds . " >" . $i->category . "</option>";
        }
        $nav_tools['activetypeecadmech'] = $activetypeecadmech;

        $ecadprod = "<option value=''>--SELECT--</option>";
        $ecadprod1 = $this->ecm_db_model->category(498);
        foreach ($ecadprod1 as $i) {
            //$seleds="";if(@$ecadreviewn->rcomittee==$i->subtype){ $seleds="selected"; }
            $ecadprod .= "<option value='" . $i->subtype . "'  >" . $i->category . "</option>";
        }
        $nav_tools['ecadprod'] = $ecadprod;



        $rca = $this->ecm_db_model->getitemlist($requestno, 417);
        foreach ($rca as $rcalist)
            ;

        $nav_tools['allow_close'] = 0;
        if (count($rca) == 0) {
            $nav_tools['allow_close'] = 1;
        }
        $nav_tools['rcareviewid'] = @$rcalist->itemno;

        $rcause = "<option value=''>--SELECT--</option>";
        $rcause1 = $this->ecm_db_model->category(99);
        // echo $this->db->last_query();
       $catname=  trim($this->ecm_db_model->  getSelectionValue(@$list->category));
       
        foreach ($rcause1 as $i) {
            $seleds = "";
            if (@$rcalist->header == $i->main || $i->category ==  $catname) {
                $seleds = "selected='selected'";
            }
            
            $rcause .= "<option value='" . $i->main . "' " . $seleds . " >" . $i->category . "</option>";
        }
        // $seleds='';
        // if($catname=='CUSTOMER REQUIREMENT(EXTERNAL)'){
        //     $seleds = "selected";
          
        // }
        // $rcause .= '<option id="1" value="1" '. $seleds.'>CUSTOMER REQUIREMENT(EXTERNAL)</option>';

   
         
        $nav_tools['rcause'] = $rcause;

        $rcausestatus = "<option value=''>--SELECT--</option>";
        $rcausestatus1 = $this->ecm_db_model->category(795);
        foreach ($rcausestatus1 as $i) {
            $seleds = "";
            if (@$rcalist->revno == $i->main) {
                $seleds = "selected";
            }
            $rcausestatus .= "<option value='" . $i->main . "' " . $seleds . " >" . $i->category . "</option>";
        }
        $drcausestatus = "<option value=''>--SELECT--</option>";
        $drcausestatus1 = $this->ecm_db_model->category(800);
        foreach ($drcausestatus1 as $i) {
            $seleds = "";
            if (@$rcalist->changedesc == $i->main) {
                $seleds = "selected";
            }
            $drcausestatus .= "<option value='" . $i->main . "' " . $seleds . " >" . $i->category . "</option>";
        }
        $nav_tools['rcausestatus'] = $rcausestatus;
        $nav_tools['drcausestatus'] = $drcausestatus;

        $caction = "<option value=''>--SELECT--</option>";
        $caction1 = $this->ecm_db_model->category(532);
        foreach ($caction1 as $i) {
            $seleds = "";
            if (@$rcalist->itemcategory == $i->main) {
                $seleds = "selected";
            }
            $caction .= "<option value='" . $i->main . "' " . $seleds . " >" . $i->category . "</option>";
        }
        $nav_tools['caction'] = $caction;
        $nav_tools['cactiontext'] = @$rcalist->itemcategory;
        $nav_tools['rcausestatustext'] = @$rcalist->revno;
        $nav_tools['drcausestatustext'] = @$rcalist->changedesc;

        if (empty($rcalist->f14) || @$rcalist->f14 == '1970-01-01' || @$rcalist->f14 == '0000-00-00') {
            $nav_tools['f14'] = "";
        } else {
            $nav_tools['f14'] = date('d-m-Y', strtotime(@$rcalist->f14));
        }
        //$nav_tools['f14']=date('d-m-Y',strtotime(@$rcalist->f14));
        $nav_tools['ivdatetext'] = date('d-m-Y', strtotime(@$rcalist->ivdate));
        $nav_tools['poremarkstext'] = @$rcalist->poremarks;
        $nav_tools['drc'] = @$rcalist->details;
        $nav_tools['dca'] = @$rcalist->attachment;
        $nav_tools['cai'] = @$rcalist->linecomments;
        $nav_tools['rca_status'] = @$rcalist->rca_status;
        $nav_tools['planningdate'] = date('d-m-Y', strtotime(@$rcalist->planningdate));

        $rootcauseres = "<option value=''>--SELECT--</option>";
        $rootcauseres1 = $this->ecm_db_model->category(403);
        foreach ($rootcauseres1 as $i) {
            $seleds = "";
            if (@$rcalist->docno == $i->subtype) {
                $seleds = "selected";
            }
            $rootcauseres .= "<option value='" . $i->subtype . "' " . @$seleds . " >" . $i->category . "</option>";
        }
        $nav_tools['rootcauseres'] = $rootcauseres;

        $ecadpost = $this->ecm_db_model->getitemlist($requestno, 579);
        foreach ($ecadpost as $ecadpostn)
            ;
        $nav_tools['ecadpostid'] = @$ecadpostn->itemno;
        $nav_tools['docno'] = date('d-m-Y', strtotime(@$ecadpostn->docno));
        $nav_tools['ivdate'] = date('d-m-Y', strtotime(@$ecadpostn->ivdate));
        $nav_tools['ivdfdate'] = date('d-m-Y', strtotime(@$ecadpostn->ivdfdate));

        $drive1 = "<option value=''>--SELECT--</option>";
        $drive11 = $this->ecm_db_model->category(576); foreach ($drive11 as $i) {
            $seleds = "";
            if (@$ecadpostn->itemcategory == $i->main) {
                $seleds = "selected";
            }
            $drive1 .= "<option value='" . $i->main . "' " . $seleds . " >" . $i->category . "</option>";
        }
        $nav_tools['drive1'] = $drive1;

        $drive2 = "<option value=''>--SELECT--</option>";
        $drive12 = $this->ecm_db_model->category(576);
        foreach ($drive12 as $i) {
            $seleds = "";
            if (@$ecadpostn->revno == $i->main) {
                $seleds = "selected";
            }
            $drive2 .= "<option value='" . $i->main . "' " . $seleds . " >" . $i->category . "</option>";
        }
        $nav_tools['drive2'] = $drive2;

        $drive3 = "<option value=''>--SELECT--</option>";
        $drive13 = $this->ecm_db_model->category(576);
        foreach ($drive13 as $i) {
            $seleds = "";
            if (@$ecadpostn->changedesc == $i->main) {
                $seleds = "selected";
            }
            $drive3 .= "<option value='" . $i->main . "' " . $seleds . " >" . $i->category . "</option>";
        }
        $nav_tools['drive3'] = $drive3;

        $updatedby1 = "<option value=''>--SELECT--</option>";
        $updatedby11 = $this->ecm_db_model->category(403);
        foreach ($updatedby11 as $i) {
            $seleds = "";
            if (@$ecadpostn->referanceno == $i->main) {
                $seleds = "selected";
            }
            $updatedby1 .= "<option value='" . $i->main . "' " . $seleds . " >" . $i->category . "</option>";
        }
        $nav_tools['updatedby1'] = $updatedby1;

        $updatedby2 = "<option value=''>--SELECT--</option>";
        $updatedby12 = $this->ecm_db_model->category(403);
        foreach ($updatedby12 as $i) {
            $seleds = "";
            if (@$ecadpostn->implementation == $i->main) {
                $seleds = "selected";
            }
            $updatedby2 .= "<option value='" . $i->main . "' " . $seleds . " >" . $i->category . "</option>";
        }
        $nav_tools['updatedby2'] = $updatedby2;

        $updatedby3 = "<option value=''>--SELECT--</option>";
        $updatedby13 = $this->ecm_db_model->category(403);
        foreach ($updatedby13 as $i) {
            $seleds = "";
            if (@$ecadpostn->ivstatus == $i->main) {
                $seleds = "selected";
            }
            $updatedby3 .= "<option value='" . $i->main . "' " . $seleds . " >" . $i->category . "</option>";
        }
        $nav_tools['updatedby3'] = $updatedby3;

        $faipaln = "<option value=''>--SELECT--</option>";
        $faipaln1 = $this->ecm_db_model->category(599);
        foreach ($faipaln1 as $i) {
            $seleds = ""; //if(@$ecadpostn->ivstatus==$i->main){ $seleds="selected"; }
            $faipaln .= "<option value='" . $i->main . "' " . $seleds . " >" . $i->category . "</option>";
        }
        $nav_tools['faipaln'] = $faipaln;
        $targetcount = $this->target_date_tab($requestno, array(66));
        if($requestno>56930 && $targetcount==0){
            $faiflag=true;
        }else{
            $faiflag=false;
        }
        $nav_tools['faiflag']=$faiflag;

        $faipalnprocess = "<option value=''>--SELECT--</option>";
        $faipalnprocess1 = $this->ecm_db_model->category(804);
        foreach ($faipalnprocess1 as $i) {
            if($i->main==806 &&  $faiflag==true){
                continue;
            }
            $seleds = "";
            if (@$list->faiprocess == $i->main) {
                $seleds = "selected";
            }
            $faipalnprocess .= "<option value='" . $i->main . "' " . $seleds . " >" . $i->category . "</option>";
        }
        $nav_tools['faipalnprocess'] = $faipalnprocess;

        $nav_tools['me_activities'] = $this->utilities->selectionBox(
            array(
                'select_name' => 'me_activities',
                'select_id' => 'me_activities',
                'select_width' => 150,
                'select_size' => 3,
                'select_multiple' => false,
                'tables' => array(0 => 'ecr_v2_mcat'),
                'table_fields' => array(
                    array('ecr_v2_mcat', 'main'),
                    array('ecr_v2_mcat', 'category')
                ),
                'default_condition' => 'ecr_v2_mcat.`delete1`="0"',
                'condition' => ' and `type`="20" and `company_code`="1000"',
                'order_by' => array(array('ecr_v2_mcat', 'category', 'ASC')),
                'search' => false,
                'search_fields' => '',
                'selected_value' => $list->category,
                'debug' => false,
                'required' => false
            )
        );
        if($list->subcategory==0){
            $nav_tools['ecr_subcatgory'] = $this->utilities->selectionBox(
                array(
                    'select_name' => 'ecr_subcatgory',
                    'select_id' => 'ecr_subcatgory',
                    'select_width' => 150,
                    'select_size' => 3,
                    'select_multiple' => false,
                    'tables' => array(0 => 'ecr_v2_priority_master'),
                    'table_fields' => array(
                        array('ecr_v2_priority_master', 'subcategoryindex'),
                        array('ecr_v2_priority_master', 'subcategory')
                    ),
                    'default_condition' => 'ecr_v2_priority_master.`delete1`="0"',
                    'condition' => ' ',
                    'order_by' => array(array('ecr_v2_priority_master', 'subcategoryindex', 'ASC')),
                    'search' => false,
                    'search_fields' => '',
                    'selected_value' => $list->subcategory,
                    'debug' => false,
                    'required' => false
                )
            );
        }else{
             $nav_tools['ecr_subcatgory'] =  $this->ecm_db_model->getsubcatname($list->subcategory);
            // echo $this->db->last_query();
        }
        $nav_tools['ecrpriority'] =  $this->ecm_db_model->getecrpriority($list->subcategory);
        $nav_tools['mecomment'] = $this->utilities->selectionBox(
            array(
                'select_name' => 'mecomment',
                'select_id' => 'mecomment',
                'select_width' => 150,
                'select_size' => 3,
                'select_multiple' => false,
                'tables' => array(0 => 'ecr_v2_mcat'),
                'table_fields' => array(
                    array('ecr_v2_mcat', 'main'),
                    array('ecr_v2_mcat', 'category')
                ),
                'default_condition' => 'ecr_v2_mcat.`delete1`="0"',
                'condition' => '  and (`main`="483" OR `main`="486") and `company_code`="1000"',
                'order_by' => array(array('ecr_v2_mcat', 'category', 'ASC')),
                'search' => false,
                'search_fields' => '',
                'selected_value' => @$list->mem,
                'debug' => false
            )
        );

        $nav_tools['mecommentnew'] = $this->utilities->selectionBox(
            array(
                'select_name' => 'mecommentnew',
                'select_id' => 'mecommentnew',
                'select_width' => 150,
                'select_size' => 3,
                'select_multiple' => false,
                'tables' => array(0 => 'ecr_v2_mcat'),
                'table_fields' => array(
                    array('ecr_v2_mcat', 'main'),
                    array('ecr_v2_mcat', 'category')
                ),
                'default_condition' => 'ecr_v2_mcat.`delete1`="0"',
                'condition' => ' and (`main`="484" OR `main`="485")  and `company_code`="1000"',
                'order_by' => array(array('ecr_v2_mcat', 'category', 'ASC')),
                'search' => false,
                'search_fields' => '',
                'selected_value' => @$list->mee,
                'debug' => false
            )
        );

        $nav_tools['me_execution'] = $this->utilities->selectionBox(
            array(
                'select_name' => 'me_execution',
                'select_id' => 'me_execution',
                'select_width' => 150,
                'select_size' => 3,
                'select_multiple' => false,
                'tables' => array(0 => 'ecr_v2_mcat'),
                'table_fields' => array(
                    array('ecr_v2_mcat', 'main'),
                    array('ecr_v2_mcat', 'category')
                ),
                'default_condition' => 'ecr_v2_mcat.`delete1`="0"',
                'condition' => ' and `type`="21" and `company_code`="1000"',
                'order_by' => array(array('ecr_v2_mcat', 'category', 'ASC')),
                'search' => false,
                'search_fields' => '',
                'selected_value' => $list->category,
                'debug' => false,
                'required' => false
            )
        );

        $nav_tools['horizantaldeploy'] = $this->utilities->selectionBox(
            array(
                'select_name' => 'planstatus',
                'select_id' => 'planstatus',
                'select_width' => 150,
                'select_size' => 3,
                'select_multiple' => false,
                'tables' => array(0 => 'ecr_v2_mcat'),
                'table_fields' => array(
                    array('ecr_v2_mcat', 'main'),
                    array('ecr_v2_mcat', 'shortcutname')
                ),
                'default_condition' => 'ecr_v2_mcat.`delete1`="0"',
                'condition' => ' and (`type`="4" or `main`="948" or main ="1906" or main ="2029") and (`company_code`="1000" or `company_code`= "3000" )  and `main`!="77"',
                'order_by' => array(array('ecr_v2_mcat', 'main', 'ASC')),
                'search' => false,
                'search_fields' => '',
                'selected_value' => '',
                'debug' => false,
                'required' => false
            )
        );
        $nav_tools['ivoivalidate']='';
        // $nav_tools['ivoivalidate']=$this->ivoivalidate($list->requestno);
        $function_type = $this->ecm_db_model->getshortcutnameValue($list->descipline);
        $get_comb = str_split($function_type);
        // echo in_array("E", $get_comb);
        $closing_restrict='';$nav_tools['targetdateclose']='';
        if($nav_tools['ivoivalidate'] && $this->employeedetails->getDeptCode($this->session->userdata("user_id"))=='1319'){
             $closing_restrict=" and `main`!='1509'";
        }
        if($list->targetdate=='0000-00-00'){
            $closing_restrict=" and `main` NOT IN('1509','1508','2052','2053')";
            $nav_tools['targetdateclose']='1';
        }
        
        $closing_restrict=" and `main` NOT IN ('1508','2052')";
        $nav_tools['closinglist'] = $this->utilities->selectionBox(
            array(
                'select_name' => 'closinglist',
                'select_id' => 'closinglist',
                'select_width' => 150,
                'select_size' => 3,
                'select_multiple' => false,
                'tables' => array(0 => 'ecr_v2_mcat'),
                'table_fields' => array(
                    array('ecr_v2_mcat', 'main'),
                    array('ecr_v2_mcat', 'category')
                ),
                'default_condition' => 'ecr_v2_mcat.`delete1`="0"  '.$closing_restrict.'',
                'condition' => ' and `type`="415" and `company_code`="1000"',
                'order_by' => array(array('ecr_v2_mcat', 'category', 'ASC')),
                'search' => false,
                'search_fields' => '',
                'selected_value' => '',
                'debug' => false,
                'required' => false
            )
        );
        $nav_tools['isimmediate'] = $isimmediate;
        $nav_tools['loc_randd'] = $this->employeedetails->getLocationCode(@$list->createdby);


        $docreviewpcb = "";
        $trdata = $this->ecm_db_model->getreviewitemlist($requestno);
        if (!empty($trdata[0]->timestamp)) {
            $noofdays = $this->ecm_db_model->getnoofcompleteddays(date('Y-m-d', strtotime(@$trdata[0]->timestamp)), date('Y-m-d'));
            $noofdayscount = $this->ecm_db_model->enabledcategory(1504);
            if (@$noofdays > @$noofdayscount) {
                $docreviewpcb .= "<td>Reason For Delay</td>
                                <td><textarea  id='rfdreviewpcb' name='rfdreviewpcb' style='width :145px; height:35px;' ></textarea></td>";
            }
        } else {
            //15_12_2021
            $noofdays = $this->ecm_db_model->getnoofcompleteddays(date('Y-m-d', strtotime(@$list->date)), date('Y-m-d'));
            $noofdayscount = $this->ecm_db_model->enabledcategory(1504);
            if (@$noofdays > @$noofdayscount) {
                $docreviewpcb .= "<td>Reason For Delay</td>
                                <td><textarea  id='rfdreviewpcb' name='rfdreviewpcb' style='width :145px; height:35px;' ></textarea></td>";
            }
        }
        // 910655
        @$stnd_data = $this->ecm_db_model->getreviewiditemlistlastest($requestno, 2060);
        foreach (@$stnd_data as $data)
        ;
        $nav_tools['exterprob_comm'] = !empty(@$data->exterprob_comm) ? $data->exterprob_comm : '';
        $nav_tools['designerfeedback'] = (@$data->designerfeedback == '1') ? 'YES' : 'NO';

        $nav_tools['product_prf'] = (@$data->product_prf == '1') ? 'YES' : 'NO';
        $nav_tools['product_prf_comm'] = !empty(@$data->product_prf_comm) ? $data->product_prf_comm : '';

        $nav_tools['legal_req'] = (@$data->legal_req == '1') ? 'YES' : 'NO';
        $nav_tools['legal_req_comm'] = !empty(@$data->legal_req_comm) ? $data->legal_req_comm : '';

        $nav_tools['failurestatus'] = (@$data->failurestatus == '1') ? 'YES' : 'NO';
        $nav_tools['against_failure'] = !empty(@$data->against_failure) ? $data->against_failure : '';

        $nav_tools['feild_trls'] = (@$data->feild_trls == '1') ? 'Required' : 'Not Required';
        $nav_tools['feild_trls_txt'] = !empty(@$data->feild_trls_txt) ? $data->feild_trls_txt : '';
        $nav_tools['month_valid'] = @$data->month_valid; 
        // 910655
        $nav_tools['docreviewpcb'] = @$docreviewpcb;
        if ($empcode != '') {
            $this->load->view('ecm_confm_view',$nav_tools); 
        } else {
            $this->load->view('error');
        }
        $this->load->view('footer');

    }
    function getApprovalby($doc_approval){
        if ($doc_approval == 1) {
            $doc_approval = "Checked And Approved By Designer";
        } else if ($doc_approval == 2) {
            $doc_approval = "Checked And Approved By ME-Team";
        }
        else if ($doc_approval == 3) {
            $doc_approval = "Checked By Designer And Approved By ME-Team";
        }
        else if ($doc_approval == 4) {
            $doc_approval = "Checked By ME And Approved BY Designer";
        }
        return  $doc_approval;
    }
    function attachmentdwn2()
    {
        // $file=$this->uri->segment(4);
        // $file_ext=explode('.',$file);
        // $this->load->helper('download');
        // $path=file_get_contents(getcwd().'/application/views/attachments/ECM/MAILATTACHMENTS/'.$file);
        // //force_download($file,$path);
        // force_download('ECM.'.$file_ext[1],$path);
        // ob_end_clean();
        $this->load->helper('download');
        $slno = $this->uri->segment(4);
        $main_tr_endlist = $this->ecm_db_model->getatt($slno);
        $filename = $main_tr_endlist[0]['attachment'];
        // echo $this->db->last_query();exit;
        $path = file_get_contents(getcwd() . '/application/views/attachments/ECM/USERDOC/' . $filename);
        force_download($filename, $path);
        
    }
/**/
    
} //End of class

?>
