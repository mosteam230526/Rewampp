<?php
/**
 * ark Admin Panel for Codeigniter
 * Author: Abhishek R. Kaushik
 * downloaded from http://devzone.co.in
 *
 */
if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Dashboard extends CI_Controller 
{ 
    public function __construct() 
    {
        parent::__construct();
        $this->load->library('form_validation');
        $this->load->model('employeedetails');
        $this->load->model('inbox/header_model');        
        $this->load->library('session');
        $this->load->library('navigationmenu');
        if (!$this->session->userdata("user_id")) {
            //redirect('admin/home');
             echo "haii";
        }
    }

    public function index() 
    {

        $data['title']="Inbox";
        $data['empcode']=$this->session->userdata("user_id");
        $data['employeedetails']=$this->employeedetails->getEmployeeName($this->session->userdata("user_id"));
        $data['navigationmenu']=$this->navigationmenu->navigationTabs();

        $this->load->view('header',$data);

        $arr['page']='dash';
        $this->load->view('inbox/vwDashboard',$arr);
        $this->load->view('inbox/test');
        $this->load->view('footer');
    }

    public function dummy() 
    {
        $data['title']="Inbox";
        $data['empcode']=$this->session->userdata("user_id");
        $data['employeedetails']=$this->employeedetails->getEmployeeName($this->session->userdata("user_id"));
        $data['navigationmenu']=$this->navigationmenu->navigationTabs();

        $this->load->view('header',$data);

        $nav_tools['page']='dash';

        $nav_tools['leaverecords']=$this->header_model->getLeavecount();
        $nav_tools['pahrcount']=$this->header_model->getPahrcount();
        $nav_tools['odcount']=$this->header_model->getApprovalOD_PermissionList();
        $nav_tools['otcount']=$this->header_model->getOTonOD();
        $nav_tools['PerMiscount']=$this->header_model->getPermission();
        $nav_tools['hrcount']=$pahrcount+$leaverecords+$odcount+$otcount+$PerMiscount;

        $user_id=$this->session->userdata("user_id");
        $nav_tools['sesion_id']="sess_".$this->employeedetails->getEmpmd5(array('empcode'=>$this->session->userdata("user_id")));
        $nav_tools['ass_role']=$this->employeedetails->getAssRole($user_id);

        @$nav_tools['POrecords']=@$this->header_model->getPOcount();
        $nav_tools['POapproval']=@$this->header_model->getPOApprovalcount();
        $nav_tools['EDProd']=$this->header_model->getEDProdcount();


        if($this->session->userdata("user_id")==900035||$this->session->userdata("user_id")==900064||$this->session->userdata("user_id")==900236||$this->session->userdata("user_id")==902128||$this->session->userdata("user_id")==902295){
           $nav_tools['HOD_Assign']=$this->header_model->getHODAssigncount();
       } 

       $nav_tools['usercnt']=$this->header_model->geusercntList();
       $nav_tools['Assignedcnt']=$this->header_model->geAssignedList();
       
       $nav_tools['metrackercount']=$EDProd+@$HOD_Assign+$usercnt+$Assignedcnt;
       
       $nav_tools['nnsrecords']=$this->header_model->getNnscount();
       $nav_tools['fairecords']=$this->header_model->getFAIcount();
       $nav_tools['getGL_FAIcount']=$this->header_model->getGL_FAIcount();
       $nav_tools['maincount']=$this->header_model->getmaintanncecount();
       $nav_tools['lomcount']=$this->header_model->getLomCount();
       $nav_tools['qccount']=$this->header_model->qccount();
       $nav_tools['cipcount']=$this->header_model->cipcount();
       $nav_tools['trainycount']=$this->header_model->gettrainingcount($user_id);
       // $trainycount=0;

       $nav_tools['$workshopcount']=$this->header_model->getWorkshopcount();
       $nav_tools['ecmcount']=$this->header_model->getalldataCount();
       //$ecmcount=0;
       //$rmcount=$this->header_model->getrmlist();
       $nav_tools['sugghodcount']=$this->header_model->gethodlist();
       $nav_tools['drawingCount']=$this->header_model->getDrawingCount();
       
       $nav_tools['drawingCount1']=$this->header_model->getDrawingCount1();
       $nav_tools['ncCount']=$this->header_model->ncCount();
       //$nav_tools['sugghodcount'] = $sugghodcount+$rmcount;

       $nav_tools['plannigcount']=$this->header_model->planning_hodapproval_list();
       //$nav_tools['plannigcount']=@count($plannigdata);

       $nav_tools['designerCount']=$this->header_model->designerCount();
       $nav_tools['designerCountnotfound']=$this->header_model->designerCountnotfound();
       $nav_tools['marktng_teamcount']=$this->header_model->marktng_teamcount();
       
       
       $nav_tools['apCount']=$this->header_model->apCount();
       $nav_tools['mmaudesignerCount']=$this->header_model->mmaudesignerCount();
       
       
       $nav_tools['igi_design_cnt']=$this->header_model->igi_design_cnt();
       $nav_tools['igi_testing_cnt']=$this->header_model->igi_testing_cnt();
       $nav_tools['igi_verification_cnt']=$this->header_model->igi_verification_cnt();
       $nav_tools['igi_count']=$igi_design_cnt+$igi_testing_cnt+$igi_verification_cnt;
       
       $nav_tools['getprsdata']=$this->header_model->getprsdata();
       $nav_tools['getprsdata_cap']=$this->header_model->getprsdata_cap();
       
       $nav_tools['getbomdata_v']=$this->header_model->getbomdatav();
       $nav_tools['getbomdata_v1']=$this->header_model->getbomdatav1();
       $nav_tools['getbomdata_a']=$this->header_model->getbomdataa();
       $nav_tools['getbomdataextend']=$this->header_model->getbomdataextend();
       $nav_tools['getnoofcompleteddaysfuture']=$this->header_model->getnoofcompleteddaysfuture();
       $nav_tools['getbomrevertdatafuture']=$this->header_model->getbomrevertdatafuture();
       
       $nav_tools['getbomdata_vatp']=$this->header_model->getbomdatavatp();
       $nav_tools['getbomdata_v1atp']=$this->header_model->getbomdatav1atp();
       $nav_tools['getbomdata_aatp']=$this->header_model->getbomdataaatp();
       
       $nav_tools['getbomdata_vwd']=$this->header_model->getbomdatavwd();
       $nav_tools['getbomdata_awd']=$this->header_model->getbomdataawd();
       $nav_tools['getbomdata_v1wd']=$this->header_model->getbomdatav1wd();
       
       $nav_tools['getbomdata_vwf']=$this->header_model->getbomdatavwf();
       $nav_tools['getbomdata_awf']=$this->header_model->getbomdataawf();
       $nav_tools['getbomdata_v1wf']=$this->header_model->getbomdatav1wf();
       
       $nav_tools['getbomdata_vsd']=$this->header_model->getbomdatavsd();
       $nav_tools['getbomdata_v1sd']=$this->header_model->getbomdatav1sd();
       $nav_tools['getbomdata_asd']=$this->header_model->getbomdataasd();
       
       $nav_tools['getbomdata_vsf']=$this->header_model->getbomdatavsf();
       $nav_tools['getbomdata_v1sf']=$this->header_model->getbomdatav1sf();
       $nav_tools['getbomdata_asf']=$this->header_model->getbomdataasf();
       
       $nav_tools['getbomdata_aimsm']=$this->header_model->getbomdataaimsm();
       $nav_tools['getbomdata_aimsp']=$this->header_model->getbomdataaimsp();
       $nav_tools['getbomdata_apad']=$this->header_model->getbomdataapad();
       
       $nav_tools['getbomdata_vps']=$this->header_model->getbomdatavps();
       $nav_tools['getbomdata_v1ps']=$this->header_model->getbomdatav1ps();
       $nav_tools['getbomdata_aps']=$this->header_model->getbomdataaps();
       
       $nav_tools['getbomdata_vfc']=$this->header_model->getbomdatavfc();
       $nav_tools['getbomdata_v1fc']=$this->header_model->getbomdatav1fc();
       $nav_tools['getbomdata_afc']=$this->header_model->getbomdataafc();
       
       $nav_tools['getbomdata_vqp']=$this->header_model->getbomdatavqp();
       $nav_tools['getbomdata_v1qp']=$this->header_model->getbomdatav1qp();
       $nav_tools['getbomdata_aqp']=$this->header_model->getbomdataaqp();
       
       $nav_tools['getbomdata_vcpa']=$this->header_model->getbomdatavcpa();
       $nav_tools['getbomdata_v1cpa']=$this->header_model->getbomdatav1cpa();
       $nav_tools['getbomdata_acpa']=$this->header_model->getbomdataacpa();
       
       $nav_tools['getbomdata_ved']=$this->header_model->getbomdataved();
       $nav_tools['getbomdata_v1ed']=$this->header_model->getbomdatav1ed();
       $nav_tools['getbomdata_aed']=$this->header_model->getbomdataaed();
       
       $nav_tools['getbomdata_vsop']=$this->header_model->getbomdatavsop();
       $nav_tools['getbomdata_v1sop']=$this->header_model->getbomdatav1sop();
       $nav_tools['getbomdata_asop']=$this->header_model->getbomdataasop();
       
       $nav_tools['getDCDReclist_d']=$this->header_model->getDCDReclist();
       $nav_tools['getDCDReclist_datp']=$this->header_model->getDCDReclistatp();
       $nav_tools['getDCDReclist_dsd']=$this->header_model->getDCDReclistsd();
       $nav_tools['getDCDReclist_dsf']=$this->header_model->getDCDReclistsf();
       $nav_tools['getDCDReclist_dwf']=$this->header_model->getDCDReclistwf();
       $nav_tools['getDCDReclist_dwd']=$this->header_model->getDCDReclistwd();
       $nav_tools['getDCDReclist_dimsm']=$this->header_model->getDCDReclistimsm();
       $nav_tools['getDCDReclist_dimsp']=$this->header_model->getDCDReclistimsp();
       $nav_tools['getDCDReclist_dpad']=$this->header_model->getDCDReclistpad();
       $nav_tools['getDCDReclist_dps']=$this->header_model->getDCDReclistps();
       $nav_tools['getDCDReclist_dfc']=$this->header_model->getDCDReclistfc();
       $nav_tools['getDCDReclist_dqp']=$this->header_model->getDCDReclistqp();
       $nav_tools['getDCDReclist_dcpa']=$this->header_model->getDCDReclistcpa();
       $nav_tools['getDCDReclist_ded']=$this->header_model->getDCDReclisted();
       $nav_tools['getDCDReclist_dsop']=$this->header_model->getDCDReclistsop();       
       
       $nav_tools['getmmaruserfeedback']=$this->header_model->getmmaruserfeedback();
       
       $nav_tools['getcft']=$this->header_model->getcft();
       $nav_tools['getcfthod']=$this->header_model->getcfthod();
       $nav_tools['hodappovlom']=$this->header_model->getlomhodApprov();
   
       $nav_tools['getalldatainputs']=$this->header_model->getalldatainputs();
       $nav_tools['getbominputsdata']=$this->header_model->getbominputsdata();
       $nav_tools['getbominputsdata1']=$this->header_model->getbominputsdata1();
       $nav_tools['getbominputsdata2']=$this->header_model->getbominputsdata2();
       $nav_tools['getbomrevert']=$this->header_model->getbomrevert();
       $nav_tools['getbomsubmit']=$this->header_model->getbomsubmit();
       
       $nav_tools['getalldatanew']=$this->header_model->getalldatanew();
       
       $nav_tools['bomrevertlist']=$this->header_model->bomrevertlist();
       //$getpeer="";
       $nav_tools['getpeer']=$this->header_model->getpeer();
       $nav_tools['getmmcrpeer']=$this->header_model->getmmcrpeer();
       $nav_tools['getdesinerpcnapproval']=$this->header_model->getdesinerpcnapproval();
       $nav_tools['getmaterialconf']=$this->header_model->getmaterialconf();
       
       $nav_tools['getmmauuser']=$this->header_model->getmmauuser();
       $nav_tools['getmmaruser']=$this->header_model->getmmaruser();
       $nav_tools['getucphodapprove']=$this->header_model->getucphodapprove();
       
       $nav_tools['getdesinerreplyapprovalmmau']=$this->header_model->getdesinerreplyapprovalmmau();
       $nav_tools['getdesinerreplyapproval']=$this->header_model->getdesinerreplyapproval();
       
       $nav_tools['getmmcruser']=$this->header_model->getmmcruser();
       $nav_tools['getofvalues']=$this->header_model->getofvalues();
       
       $nav_tools['getdesignerlisthod']=$this->header_model->getdesignerlisthod();    
       $nav_tools['getdesignerlisthodnew']=$this->header_model->getdesignerlisthodnew(); 

       $nav_tools['inspect_entry_records_hod']=$this->header_model->getInspectcount();
       $nav_tools['inspect_entry_records_gl']=$this->header_model->getInspectcountgl(); 
       /* Mtpl ME Tracker Feedback  Start  */ 
       $nav_tools['mtpl_me_eval']=$this->header_model->mtpl_me_evalpending();
       $nav_tools['mtpl_me_hodapp']=$this->header_model->gethodlistMTME();
       /* End */
        
        $nav_tools['deptcode']=$this->employeedetails->getDeptCode($user_id);

        //        if($user_id==903916){
//            $dept="";
//            //$dept=" and ksn.`hod`='900029'";
//        }else{
            $dept=" and ksn.`hod`='".$user_id."'";
//        }

        $order=" order by um.`empname`";

        $fqry=" and ksn.`hod_aprl_sts`='0' ".$dept;
        //echo "select ksn.* from `kss_ntry` ksn,`user_master` um where um.`empcode`=ksn.`empcode` and ksn.`slno`<>'0' ".$fqry.$order;
        $query=$this->db->query("select ksn.* from `kss_ntry` ksn,`user_master` um where um.`empcode`=ksn.`empcode` and ksn.`slno`<>'0' and ksn.`ntry_date`>'2015-12-31' ".$fqry.$order);
        $arr['kaizen_hod_data'] = $query->result_array();
        $nav_tools['kaizen_hod']=@count($arr['kaizen_hod_data']);


//           if($user_id==903916  || $user_id==902555){
//            $fqry=" and ksn.`gl_sts`='0' ";
//            //$fqry=" and ksn.`gl` LIKE '%900029%' and ksn.`gl_sts`='0'";
//        }else{
            $fqry=" and ksn.`gl` LIKE '%".$user_id."%' and ksn.`gl_sts`='0'";
//        }

        $order=" order by um.`empname`";
        $qvalue="select ksn.* from `kss_ntry` ksn,`user_master` um where um.`empcode`=ksn.`empcode` and ksn.`slno`<>'0' and ksn.`ntry_date`>'2015-12-31' ".$fqry.$order;
        $arr['kaizen_gl'] = $this->db->query($qvalue)->result_array();
        $nav_tools['kaizengl']=@count($arr['kaizen_gl']);

          $role=$this->employeedetails->getAssRole($user_id);
          if($role=='GL'){
              $nav_tools['kaizencount']=$nav_tools['kaizengl'];
          }elseif($role=='HOD'){
              $nav_tools['kaizencount']=$nav_tools['kaizen_hod'];
          }else{
             $nav_tools['kaizencount']=$nav_tools['kaizengl']+$nav_tools['kaizen_hod'];
          }


          $nav_tools['audit_count']=$this->header_model->get_count_auditee();

        $nav_tools['vnvhodlist']=$this->header_model->get_hod_list();
       $nav_tools['vnvucpcount']=$this->header_model->get_ucp_list();
           $nav_tools['tourhod']=$this->header_model->gettourHodlist();           
           $nav_tools['pcnPeerVer']=$this->header_model->pcnPeerVer();           
           
        /*$bothmmarcount=@$mmaudesignerCount+@$lomcount+
 $getbomdata_v+$getbomdata_v1+$getbomdata_a+$getbomdata_vatp+$getbomdata_v1atp+$getbomdata_aatp+$getbomdata_vwd+$getbomdata_awd+$getbomdata_vwf+$getbomdata_awf
 +$getbomdata_vsd+$getbomdata_v1sd+$getbomdata_asd+$getbomdata_vsf+$getbomdata_v1sf+$getbomdata_asf+$getbomdata_v1wd+
 +$getbomdata_v1wf+$getbomdata_aimsm+$getbomdata_aimsp+$getbomdata_apad+$getbomdata_vps+$getbomdata_v1ps+$getbomdata_aps+$getbomdata_vfc+$getbomdata_v1fc+$getbomdata_afc+
       $getbomdata_vqp+$getbomdata_v1qp+$getbomdata_aqp+$getbomdata_vcpa+$getbomdata_v1cpa+$getbomdata_acpa+$getbomdata_ved+$getbomdata_v1ed+$getbomdata_aed
                +$getbomdata_vsop+$getbomdata_v1sop+$getbomdata_asop;*/
        $nav_tools['bothmmarcount']=$nav_tools['apCount']+@$nav_tools['mmaudesignerCount']+$nav_tools['designerCount']+$nav_tools['designerCountnotfound']+$nav_tools['getdesignerlisthodnew']+$nav_tools['getdesinerpcnapproval']+@$nav_tools['lomcount']+$nav_tools['getbomdata_vatp']+$nav_tools['getbomdata_v1atp']+$nav_tools['getbomdata_aatp']+$nav_tools['getbomdata_vwd']+$nav_tools['getbomdata_awd']+$nav_tools['getbomdata_vwf']+$nav_tools['getbomdata_awf']+$nav_tools['getbomdata_vsd']+$nav_tools['getbomdata_v1sd']+$nav_tools['getbomdata_asd']+$nav_tools['getbomdata_vsf']+$nav_tools['getbomdata_v1sf']+$nav_tools['getbomdata_asf']+$nav_tools['getbomdata_v1wd']+$nav_tools['getbomdata_v1wf']+$nav_tools['getbomdata_aimsm']+$nav_tools['getbomdata_aimsp']+$nav_tools['getbomdata_apad']+$nav_tools['getbomdata_vps']+$nav_tools['getbomdata_v1ps']+$nav_tools['getbomdata_aps']+$nav_tools['getbomdata_vfc']+$nav_tools['getbomdata_v1fc']+$nav_tools['getbomdata_afc']+$nav_tools['getbomdata_vqp']+$nav_tools['getbomdata_v1qp']+$nav_tools['getbomdata_aqp']+$nav_tools['getbomdata_vcpa']+$nav_tools['getbomdata_v1cpa']+$nav_tools['getbomdata_acpa']+$nav_tools['getbomdata_ved']+$nav_tools['getbomdata_v1ed']+$nav_tools['getbomdata_aed']
                +$nav_tools['getbomdata_vsop']+$nav_tools['getbomdata_v1sop']+$nav_tools['getbomdata_asop'];

        $nav_tools['doc_respo']=$this->header_model->getArraytable('drawing_tot_doc_inputs'," and ((`stuatus`=0 and `responsibility` LIKE '%".$this->session->userdata("user_id")."%') or (`stuatus`=1 and `response` LIKE '%".$this->session->userdata("user_id")."%'))");

        $nav_tools['lom_alt_not_tired']=$this->header_model->altNotDate();        
        //ecm new version         
        $nav_tools['getrejectstatus']=$this->header_model->getrejectstatus();
       $nav_tools['getlinerejectstatus']=$this->header_model->getlinerejectstatus();
       $nav_tools['getbomstatus']=$this->header_model->getbomstatusnew();
       $nav_tools['getestimationstatus']=$this->header_model->getestimationstatus();
       $nav_tools['getproductstatus']=$this->header_model->getproductstatus();
       $nav_tools['getplanningstatus']=$this->header_model->getplanningstatus();
       $nav_tools['ecmdesinerlist']=$this->header_model->ecmdesinerlist();
       
       $nav_tools['ecmdesinerlist1']=$this->header_model->ecmdesinerlist1();
       $nav_tools['getecadpost']=$this->header_model->getecadpost();
       $nav_tools['getidfstatus']=$this->header_model->getidfstatus();
       $nav_tools['getplanningstatusfai']=$this->header_model->getplanningstatusfai();
       $nav_tools['getplanningstatusfai1']=$this->header_model->getplanningstatusfai1();       
       
       $nav_tools['ecmplist']=$this->header_model->ecmplist();
       $nav_tools['ecmdraftlist']=$this->header_model->ecmdraftlist('1');
       $nav_tools['faidept']=$this->header_model->faidept();
       //$nav_tools['faimedept']=$this->header_model->faimedept();
       $nav_tools['faidesignermedept']=$this->header_model->faidesignermedept();
       $nav_tools['faincconfirmation']=$this->header_model->faincconfirmation();
       
       $nav_tools['planningconfirmation']=$this->header_model->planningconfirmation();
       $nav_tools['materailconfirmation']=$this->header_model->materailconfirmation();
       $nav_tools['ecmenduserlist']=$this->header_model->ecmenduserlist();
       $nav_tools['ecmpdfuserlist']=$this->header_model->ecmpdfuserlist();
       $nav_tools['inviewofimplist']=$this->header_model->inviewofimplist();
       
       $nav_tools['ecmplanverification']=$this->header_model->ecmplanverification();
       $nav_tools['ecmiar']=$this->header_model->ecmiar();
       $nav_tools['ecmiar1']=$this->header_model->ecmiar1();
       $nav_tools['ecmiar2']=$this->header_model->ecmiar2();
       $nav_tools['getreqdata']=$this->header_model->getreqdata();
       $nav_tools['getrca_data']=$this->header_model->getrca_data();
       
       $nav_tools['getinspectioncnt']=$this->header_model->getinspectioncnt(); 

       $nav_tools['authplan']=$this->header_model->ecmauthrization($this->session->userdata("user_id"),1300);//planning authorization
        $nav_tools['authmate']=$this->header_model->ecmauthrization($this->session->userdata("user_id"),1301);//Material authorization
        $nav_tools['authpdfb']=$this->header_model->ecmauthrization($this->session->userdata("user_id"),'499,500,501,1295,1296');//ecad production feedback authorization
        $nav_tools['authecad']=$this->header_model->ecmauthrization($this->session->userdata("user_id"),1366);//ecad authorization
        $nav_tools['authivoi']=$this->header_model->ecmauthrization($this->session->userdata("user_id"),'1563,586,587,588,589,590,592,593,594,595');//in view of implementation
       
       $nav_tools['getplanningstatus']=0;//make zero for madhavi&jyothi requirement 
       
        if(empty($nav_tools['authplan'])){
           $nav_tools['getplanningstatus']=0;$nav_tools['getplanningstatusfai']=0;$nav_tools['getplanningstatusfai1']=0;$nav_tools['planningconfirmation']=0;$nav_tools['ecmiar']=0;$nav_tools['ecmiar2']=0;
        }
        
        if(empty($nav_tools['authpdfb'])){
           $nav_tools['getproductstatus']=0;
        }
        
        if(empty($nav_tools['authecad'])){
            $nav_tools['getidfstatus']=0;
        }
        
        if(empty($nav_tools['authmate'])){
            $nav_tools['materailconfirmation']=0;
        }
        
       if(empty($nav_tools['authivoi'])){
            $nav_tools['inviewofimplist']=0;
        }
        
        
       $nav_tools['ecm_count']=$nav_tools['ecmplist']+$nav_tools['ecmdraftlist']+$nav_tools['getrejectstatus']+$nav_tools['getlinerejectstatus']+$nav_tools['getreqdata']+$nav_tools['getbomstatus']+$nav_tools['getestimationstatus']+$nav_tools['getproductstatus']+$nav_tools['getplanningstatus']+$nav_tools['ecmdesinerlist']+$nav_tools['getecadpost']+$nav_tools['getidfstatus']+$nav_tools['getplanningstatusfai']+$nav_tools['getplanningstatusfai1']+$nav_tools['faidept']+$nav_tools['faidesignermedept']+$nav_tools['faincconfirmation']+$nav_tools['ecmdesinerlist1']+$nav_tools['planningconfirmation']+$nav_tools['materailconfirmation']+$nav_tools['ecmenduserlist']+$nav_tools['ecmpdfuserlist']+$inviewofimplist+$nav_tools['ecmplanverification']+$nav_tools['ecmiar']+$nav_tools['ecmiar1']+$nav_tools['ecmiar2']+$nav_tools['getrca_data'];
        
        //end of ecm new version               

        $nav_tools['edpeval']=$this->header_model->getevalpending();
        $nav_tools['taglist']=$this->header_model->updationList();
        $nav_tools['endpendlist']=$this->header_model->endpendlist();
        $nav_tools['getuserlist']=$this->header_model->getuserlist();
        $nav_tools['edpdata']=$this->header_model->getEdphod();
        $nav_tools['getEdpApp']=$this->header_model->getEdpApp();
        $nav_tools['getEdpRvrt']=$this->header_model->getEdpRvrt();//+$getEdpRvrt+$getEdpApp+$edpdata

        $nav_tools['totaledp']=count($nav_tools['edpeval'])+count($nav_tools['taglist'])+count($nav_tools['endpendlist'])+count($nav_tools['getuserlist'])+$nav_tools['edpdata']+$nav_tools['getEdpApp']+$nav_tools['getEdpRvrt'];

        $nav_tools['ncedpcount']="0";
        $nav_tools['nchodcount']="0";

        if($user_id=="900038"){
          $nav_tools['ncedpcount']=$this->header_model->get_edp_list();
          $nav_tools['ncedpcount']=count($nav_tools['ncedpcount']);
        }
        if($user_id=="900522"){
          $nav_tools['nchodcount']=$this->header_model->get_nchod_list();
          $nav_tools['nchodcount']=count($nav_tools['nchodcount']);
        }
         $nav_tools['trainingrecords']=$this->header_model->getOnJob_count();

         $nav_tools['tourbill_ext_admin']=$this->header_model->tourbill_ext_admin();
         $nav_tools['tourbill_ext_tl']=$this->header_model->tourbill_ext_tl();
         $nav_tools['tourbill_ext_gl']=$this->header_model->tourbill_ext_gl();
         $nav_tools['tourbill_ext_hod']=$this->header_model->tourbill_ext_hod();
         $nav_tools['tourbill_ext_acc1']=$this->header_model->tourbill_ext_acc1();
         $nav_tools['tourbill_ext_acc2']=$this->header_model->tourbill_ext_acc2();

         $nav_tools['mtpl_feedback'] = $this->header_model->mtpl_feedback();

         $nav_tools['redtag_hod'] = $this->header_model->redtag_hod();
         $nav_tools['mm_change_count']=$this->header_model->getMMCount();
         /************      Automation tracker start          *************/
         $nav_tools['mea_hod']=$this->header_model->mea_hod();
         $nav_tools['mea_mehod']=$this->header_model->mea_mehod();
         $nav_tools['mea_assnedlist']=$this->header_model->mea_assnedlist();
         $nav_tools['mea_planglist']=$this->header_model->mea_planglist();
         $nav_tools['mea_addinplist']=$this->header_model->mea_addinplist();
         $nav_tools['mea_hodlistinst']=$this->header_model->mea_hodlistinst();
         $nav_tools['mea_mehodinst']=$this->header_model->mea_mehodinst();
         $nav_tools['mea_instruser']=$this->header_model->mea_instruser();
         $nav_tools['mea_assgn_instr']=$this->header_model->mea_assgn_instr();
         $nav_tools['mea_rqststsupdate']=$this->header_model->mea_rqststsupdate();
         $nav_tools['mea_ndusrfdbck']=$this->header_model->mea_ndusrfdbck();

         $nav_tools['meautotrackercount']=$nav_tools['mea_hod']+$nav_tools['mea_mehod']+$nav_tools['mea_assnedlist']+$nav_tools['mea_planglist']+$nav_tools['mea_addinplist']+$nav_tools['mea_hodlistinst']+$nav_tools['mea_mehodinst']+$nav_tools['mea_instruser']+$nav_tools['mea_assgn_instr']+$nav_tools['mea_rqststsupdate']+$nav_tools['mea_ndusrfdbck'];
          /************      Automation tracker end          *************/

         $nav_tools['Alternate_update_count']=$this->header_model->AlternateUpdateCount();
         $nav_tools['Pcn_count']=$this->header_model->PCNCount();
         $nav_tools['Alternate_Part_Rqst']=$this->header_model->AlternatepartRqst();
         $nav_tools['NewCodeRqst']=$this->header_model->NewCodeRqst(); 


        $this->load->view('inbox/dummy_vwheader',$nav_tools);
        $this->load->view('inbox/test');
        $this->load->view('footer');
    }

}

/* End of file welcome.php */
/* Location: ./application/controllers/welcome.php */