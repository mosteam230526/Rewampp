<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Qcc extends CI_Controller
{
    /**
     * ark Admin Panel for Codeigniter
     * Author: Abhishek R. Kaushik
     * downloaded from http://devzone.co.in
     *
     */
    public function __construct()
    {
        parent::__construct();

        $this->load->model('employeedetails', "", true);
        $this->load->model('inbox/leavedetails', "", true);
        $this->load->model('inbox/nns_details', "", true);
        $this->load->model('inbox/maintainace_model', "", true);
        $this->load->model('inbox/workshop_model', "", true);
        $this->load->model('inbox/lommodel', "", true);
        $this->load->model('inbox/qcc_model', "", true);
        $this->load->library('utilities');
        $this->load->library('form_validation');
        $this->load->library('navigationmenu');
        $this->load->model('inbox/header_model');
        if (!$this->session->userdata("user_id")) {
            redirect(base_url());
        }
        //         if (!$this->session->userdata('is_admin_login')) {
//            redirect('admin/home');
//        }
    }

    public function index()
    {


        $data['title'] = "QCC";
        $data['empcode'] = $this->session->userdata("user_id");
        $data['employeedetails'] = $this->employeedetails->getEmployeeName($this->session->userdata("user_id"));
        $data['navigationmenu'] = $this->navigationmenu->navigationTabs();
        $titleData['title'] = "ECM";
        $user_id = $this->session->userdata("user_id");

        $maindata = $this->qcc_model->getalldata($user_id);
        // echo $this->db->last_query();
        $arr['records'] = @count($maindata);

        $i = 1;
        $approve_status = '';
        $main_data = '';

        foreach ($maindata as $list) {
            $check_db = $this->db->query("select * from `user_master` where `empcode`='" . $list->empcode . "'  and `crnt_sts`=1 ");
            $check_num = $check_db->num_rows();
            if ($check_num != "" || $check_num != "0") {
                $disbled = '';
                $approve_status = '<input type="radio" value="1" title="Approve" onClick="getReasonBox(' . $i . ',1)" name="approve' . $i . '" ' . $disbled . '>
                    <input type="radio" value="2"  title="Reject" onClick="getReasonBox(' . $i . ',2)" name="approve' . $i . '" ' . $disbled . '>
                    ';

                $catname = array();
                $catlist = explode(',', $list->improvement_category);
                if (in_array('1', $catlist)) {
                    $catname1 = 'productivity  ';
                    array_push($catname, $catname1[0]);
                }
                if (in_array('2', $catlist)) {
                    $catname1 = 'quality  ';
                    array_push($catname, $catname1[0]);
                }
                if (in_array('3', $catlist)) {
                    $catname1 = 'cost saving  ';
                    array_push($catname, $catname1[0]);
                }
                if (in_array('4', $catlist)) {
                    $catname1 = 'delivery  ';
                    array_push($catname, $catname1[0]);
                }
                if (in_array('5', $catlist)) {
                    $catname1 = 'morale  ';
                    array_push($catname, $catname1[0]);
                }
                if (in_array('6', $catlist)) {
                    $catname1 = 'safety  ';
                    array_push($catname, $catname1[0]);
                }
                $catvalues = join(',', $catname);
                if ($list->tool == 1) {
                    $tools = "QCC";
                } elseif ($list->tool == 2) {
                    $tools = "RIW";
                } else {
                    $tools = "OTHERS";
                }
                $main_data .= "<tr><input type='hidden' name='records' value='" . $arr['records'] . "' style='width:20px' readonly >
                                <input type='hidden'  id='regid" . $i . "' name='regid" . $i . "' value='" . $list->regid . "' />
                <td>" . $list->regid . "</td>
                <td>" . $list->regno . "</td>
                <td>" . $this->employeedetails->getName($list->empcode) . "</td>
                <td>" . $list->title . "</td>
                <td>" . $list->improvement . "</td>
                <td>" . $list->justification . "</td>
                <td>" . strtoupper($catvalues) . "</td>
                <td>" . $tools . "</td>
                <td>" . $approve_status . "</td>
                 </tr>";

                $i++;
            }
        }


        $arr['main_list'] = $main_data;



        $this->load->view('header', $data);
        $this->load->view('title', $titleData);
        $this->load->view('inbox/qcc_view', $arr);
        $this->load->view('footer');

    }

    function setApprove()
    {

        //print_r($_POST);
//exit;

        $records = $this->input->post('records');
        $user_id = $this->session->userdata("user_id");


        $approve_status = '';
        for ($i = 1; $i <= $records; $i++) {
            if ($this->input->post('approve' . $i) != '') {
                $approve_status = $this->input->post('approve' . $i);
                $ack = $this->input->post('regid' . $i);
                $array = array('hodapproved' => $approve_status);
                $status_name = '';
                if ($approve_status == 1) {
                    $status_name = 'Approved';
                } else if ($approve_status == 2) {
                    $status_name = 'Rejected';
                }


                //print_r($array);
                // echo $ack;

                $this->qcc_model->setApprove($array, $ack);

                $getDetails = $this->qcc_model->getlist($ack);
                foreach ($getDetails as $maillist)
                    if ($maillist->tool == 1) {
                        $tools = "QCC";
                    } elseif ($maillist->tool == 2) {
                        $tools = "RIW";
                    } else {
                        $tools = "LEAN";
                    }

                //$from="srikanth_p@medhaindia.com";   
                //$to="srikanth_p@medhaindia.com";
                $subject = '';
                $subject = $tools . ' Project ' . $status_name . ' with registration no is : ' . $maillist->regno;
                $bcc = 'akankshak@medha.com';
                //$cc='';
                $from = $this->employeedetails->getMailId($user_id);
                $to = $this->employeedetails->getMailId(901698);

                $improve_cat = $maillist->improvement_category;
                $improve_cat = explode(",", $maillist->improvement_category);
                $improve_cat = array_map('trim', $improve_cat);

                if (array_intersect($improve_cat, ["6", "7", "8"])) {
                    $to .= "," . $this->employeedetails->getMailId(911776)
                        . "," . $this->employeedetails->getMailId(902924);
                }


                $cc = $this->employeedetails->getMailId($maillist->empcode) . "," . $from;
                $body = '';
                $body .= '<html><body style="background-color: #e3e3e3; ">';
                $body .= '<i>Dear Associate,</i><br /></br>';
                $body .= 'Please register the below ' . $tools . ' project in MOS';
                $body .= '<br /><br />
                    <table border="1" cellpadding="0" cellspacing="0">
                    <tr style="background-color: white;"><td><b>Emp Name</b></td><td>' . $this->employeedetails->getName($maillist->empcode) . '</td></tr>
                    <tr style="background-color: white;"><td><b>Title</b></td><td>' . $maillist->title . '</td></tr>
                    <tr style="background-color: white;"><td><b>Theme</b></td><td>' . $maillist->improvement . '</td></tr>';

                $body .= '</table>';
                $body .= '</br>';
                $body .= '<br>Thanks & Regards,<br>';
                $body .= '<em>' . $this->employeedetails->getName($user_id) . '</em>';
                $body .= '</body></html>';
                $mailArray = array('from' => $from, 'to' => $to, 'cc' => $cc, 'bcc' => $bcc, 'subject' => $subject, 'body' => $body);
                //print_r($mailArray);
                $this->utilities->sendingmail($mailArray);
                unset($to, $cc, $bcc, $subject, $body);
            }

        }

        redirect('inbox/qcc/index');
    }

    function get_category($cat_id)
    {

        $cat_name = $this->utilities->getConditionData(array(
            'table' => 'maintenance_cotegory_master',
            'field' => 'cat_name',
            'required_field' => 'cat_name'
            ,
            'condition' => ' and `cat_no`="' . $cat_id . '" '
        ));
        return $cat_name;
    }
    function getPurpose_name($array = array())
    {


        $purname = $this->utilities->getConditionData(array(
            'table' => 'workshop_purpose_master_lpo',
            'field' => 'purpose_name',
            'required_field' => 'purpose_name'
            ,
            'condition' => ' and `purpose_id`="' . $array['purpose_id'] . '" '
        ));
        return $purname;
    }
    function cip_list_show()
    {
        $data['title'] = "CIP Page";
        $empcode = $this->session->userdata("user_id");
        $data['empcode'] = $empcode;
        $data['employeedetails'] = $this->employeedetails->getEmployeeName($empcode);
        $data['empDept'] = $this->employeedetails->getDept($empcode);
        $data['navigationmenu'] = $this->navigationmenu->navigationTabs();
        $this->load->view('header', $data);

        $titleData['title'] = "CIP Page";
        $this->load->view('title', $titleData);

        $nav_tools['tr'] = "";
        $historyArr = $this->qcc_model->getcipalldata($this->session->userdata("user_id"));
        $i = 1;
        foreach ($historyArr as $list) {
            $catname = array();
            $catlist = explode(',', $list->improvement_category);
            if (in_array('1', $catlist)) {
                $catname1 = 'productivity  ';
                array_push($catname, $catname1[0]);
            }
            if (in_array('2', $catlist)) {
                $catname1 = 'quality  ';
                array_push($catname, $catname1[0]);
            }
            if (in_array('3', $catlist)) {
                $catname1 = 'cost saving  ';
                array_push($catname, $catname1[0]);
            }
            if (in_array('4', $catlist)) {
                $catname1 = 'delivery  ';
                array_push($catname, $catname1[0]);
            }
            if (in_array('5', $catlist)) {
                $catname1 = 'morale  ';
                array_push($catname, $catname1[0]);
            }
            if (in_array('6', $catlist)) {
                $catname1 = 'safety  ';
                array_push($catname, $catname1[0]);
            }
            $catvalues = join(',', $catname);

            $nav_tools['tr'] .= "<tr>
                <td><input type='hidden' id='isreject" . $i . "' name='isreject" . $i . "' value='0' />
                    <input type='radio' name='approve" . $i . "' id='approve" . $i . "'  onchange='oncheck1(" . $i . ")' title='Approve'/>
                    <input type='radio' name='approve" . $i . "' id='reject" . $i . "' onchange='oncheck2(" . $i . ")'  title='Reject'/>
                    <input type='radio' name='approve" . $i . "' id='review" . $i . "' onchange='oncheck3(" . $i . ")' title='Review'/>
                    <input type='radio' name='horizantal" . $i . "' id='horizantal" . $i . "'  title='Horizantal Deployment'/>
                    <br><textarea style='width :105px; height:35px;' id='prs_comment" . $i . "' class='textareawidth' name='prs_comment" . $i . "' ></textarea>
                </td>
                 <td>
                <input type='hidden'  id='regid" . $i . "' name='regid" . $i . "' value='" . $list->regid . "' />
                    " . $list->regid . "<br/><a  href='" . base_url() . "index.php/inbox/qcc/cipview/" . $list->regid . "'>view</a>
                </td>
                <td>" . $this->employeedetails->getName($list->empcode) . "</td>
                <td>" . $list->title . "</td>
                <td>" . $list->improvement . "</td>
                <td>" . $list->justification . "</td>
                <td>" . strtoupper($catvalues) . "</td>
                </tr>";

            $i++;
        }
        $nav_tools['noofrows'] = $i;
        if ($empcode != '') {
            $this->load->view('inbox/cip_common_view', $nav_tools);
        } else {
            $this->load->view('error');
        }
        $this->load->view('footer');
    }
    function cipview()
    {
        $data['title'] = "CIP View";
        $data['empcode'] = $this->session->userdata("user_id");
        $data['employeedetails'] = $this->employeedetails->getEmployeeName($this->session->userdata("user_id"));
        $data['empDept'] = $this->employeedetails->getDept($this->session->userdata("user_id"));
        $data['navigationmenu'] = $this->navigationmenu->navigationTabs();
        $this->load->view('header', $data);

        $titleData['title'] = "CIP View";
        $this->load->view('title', $titleData);

        $nav_tools['tr'] = '';
        $nav_tools['tr_atta'] = '';

        $regid = $this->uri->segment(4);
        $getDetails = $this->qcc_model->getlistcip($regid);
        foreach ($getDetails as $getFields)
            ;

        $nav_tools['title'] = $getFields->title;
        $nav_tools['regdate'] = $getFields->regdate;
        $nav_tools['improvement'] = $getFields->improvement;
        $nav_tools['justification'] = $getFields->justification;
        $nav_tools['regid'] = $regid;
        $nav_tools['hodapproved'] = $getFields->hodapproved;
        $nav_tools['cip_ppt_atta'] = "<a  href='" . base_url() . "/index.php/cip/downloadppt/" . $getFields->cip_ppt . "/" . $getFields->cip_ppt_name . "'>$getFields->cip_ppt_name</a>";

        $var = explode(',', $getFields->improvement_category);
        if (in_array(1, $var) == 1) {
            $nav_tools['productivity'] = "checked";
        } else {
            $nav_tools['productivity'] = "unchecked";
        }
        if (in_array(2, $var) == 1) {
            $nav_tools['quality'] = "checked";
        } else {
            $nav_tools['quality'] = "unchecked";
        }
        if (in_array(3, $var) == 1) {
            $nav_tools['cost_saving'] = "checked";
        } else {
            $nav_tools['cost_saving'] = "unchecked";
        }
        if (in_array(4, $var) == 1) {
            $nav_tools['delivery'] = "checked";
        } else {
            $nav_tools['delivery'] = "unchecked";
        }
        if (in_array(5, $var) == 1) {
            $nav_tools['morale'] = "checked";
        } else {
            $nav_tools['morale'] = "unchecked";
        }
        if (in_array(6, $var) == 1) {
            $nav_tools['safety'] = "checked";
        } else {
            $nav_tools['safety'] = "unchecked";
        }

        $nav_tools['startdate'] = date('d-m-Y', strtotime($getFields->startdate));
        $nav_tools['targetdate'] = date('d-m-Y', strtotime($getFields->targetdate));

        $nav_tools['facilitator'] = $this->qcc_model->getteamdetals($regid, 'F');
        $nav_tools['coordinator'] = $this->qcc_model->getteamdetals($regid, 'C');
        $nav_tools['project_leader'] = $this->qcc_model->getteamdetals($regid, 'P');
        $nav_tools['dy_leader'] = $this->qcc_model->getteamdetals($regid, 'D');

        $nav_tools['facilitator_na'] = $this->employeedetails->getName($this->qcc_model->getteamdetals($regid, 'F'));
        $nav_tools['coordinator_na'] = $this->employeedetails->getName($this->qcc_model->getteamdetals($regid, 'C'));
        $nav_tools['project_leader_na'] = $this->employeedetails->getName($this->qcc_model->getteamdetals($regid, 'P'));
        $nav_tools['dy_leader_na'] = $this->employeedetails->getName($this->qcc_model->getteamdetals($regid, 'D'));


        $team = $this->qcc_model->getteammembers($regid, '1');
        $b = 1;//print_r($team);
        foreach ($team as $team_details) {
            $del = "";
            if ($getFields->hodapproved != '3' && $getFields->hodapproved != '4') {
                $del = "<input type='button' class='form-submit' onclick='removerecord($team_details->cip_id)'  id='ref" . $b . "' name='ref" . $b . "' value='Remove'    />";
            }

            $nav_tools['tr'] .= "<tr>
                <td>" . $b . "</td>
                <td>" . $this->employeedetails->getName($team_details->cip_empcode) . "</td>
                 
 </tr>";
            $b++;
        }

        $atta = $this->qcc_model->getteammembers($regid, '2');
        $c = 1;
        foreach ($atta as $atta_details) {
            $del_2 = "";
            if ($getFields->hodapproved != '3' && $getFields->hodapproved != '4') {
                $del_2 = "<input type='button' class='form-submit' onclick='removerecord($atta_details->cip_id)'  id='ref" . $b . "' name='ref" . $b . "' value='Remove'    />";
            }

            $nav_tools['tr_atta'] .= "<tr>
                <td>" . $c . "</td>
                <td>" . date('d-m-Y', strtotime($atta_details->cip_empcode)) . "</td>
                <td><a  href='" . base_url() . "/index.php/cip/downloadfile/" . $atta_details->cip_id . "'>Attachment</a></td>
               
 </tr>";
            $c++;
        }

        if ($this->session->userdata("user_id") != "" || $this->session->userdata("user_id") == "904366" || $this->session->userdata("user_id") == "904813" || ($this->session->userdata("user_id") == $getFields->empcode && $getFields->isapproved == 0)) {
            $this->load->view('inbox/cip_view', $nav_tools);
        } else {
            $this->load->view('error');
        }

        $this->load->view('footer');
    }
    function cipupdate()
    {
        //exit();
        $noofrows = $this->input->post('noofrows');
        //print_r($slno);
        for ($i = 1; $i < $noofrows; $i++) {
            //$list=$this->lommodel->getNtryDetails($reqid[$i-1]);//print_r($list);
            //$createdby=$list['createdby'];
            //$hod=$list['hod'];
            $horizantal = "0";

            $getDetails = $this->qcc_model->getlistcip($this->input->post('regid' . $i));
            foreach ($getDetails as $getFields)
                ;//print_r($getDetails);
            $catname = array();
            $catlist = explode(',', $getFields->improvement_category);
            if (in_array('1', $catlist)) {
                $catname1 = 'Productivity';
                array_push($catname, $catname1);
            }
            if (in_array('2', $catlist)) {
                $catname1 = 'Quality';
                array_push($catname, $catname1);
            }
            if (in_array('3', $catlist)) {
                $catname1 = 'Cost saving';
                array_push($catname, $catname1);
            }
            if (in_array('4', $catlist)) {
                $catname1 = 'Delivery';
                array_push($catname, $catname1);
            }
            if (in_array('5', $catlist)) {
                $catname1 = 'Morale';
                array_push($catname, $catname1);
            }
            if (in_array('6', $catlist)) {
                $catname1 = 'Safety';
                array_push($catname, $catname1);
            }
            $catvalues = join(',', $catname);
            $global_body = '';
            $global_body .= '<br /><table border="1" cellpadding="0" cellspacing="0">
                <tr style="background-color: #e3e3e3;">
                <td align="center"><b>CIP No</b></td>
                <td align="center"><b>Title</b></td>
                <td align="center"><b>Improvement</b></td>
                <td align="center"><b>Justification</b></td>
                <td align="center"><b>Category</b></td></tr>
                <tr>
                <td align="center">' . $getFields->regid . '</td>
                <td align="center">' . $getFields->title . '</td>
                <td align="center">' . $getFields->improvement . '</td>
                <td align="center">' . $getFields->justification . '</td>    
                <td align="center">' . $catvalues . '</td></tr></table>';

            $team = $this->qcc_model->getmailteammembers($getFields->regid);
            $cc_mail = array();
            foreach ($team as $team_cc) {
                array_push($cc_mail, $this->employeedetails->getMailId($team_cc->cip_empcode));
            }

            $teamf = $this->qcc_model->getteamdetals($getFields->regid, 'F');
            if (!empty($teamf)) {
                array_push($cc_mail, $this->employeedetails->getMailId($teamf));
            }
            $teamc = $this->qcc_model->getteamdetals($getFields->regid, 'C');
            if (!empty($teamc)) {
                array_push($cc_mail, $this->employeedetails->getMailId($teamc));
            }
            $teamd = $this->qcc_model->getteamdetals($getFields->regid, 'D');
            if (!empty($teamd)) {
                array_push($cc_mail, $this->employeedetails->getMailId($teamd));
            }
            $teamp = $this->qcc_model->getteamdetals($getFields->regid, 'P');
            if (!empty($teamp)) {
                array_push($cc_mail, $this->employeedetails->getMailId($teamp));
            }

            $multi_cc_mail = join(',', array_unique($cc_mail));

            if ($this->input->post('approve' . $i) == 'on' && $this->input->post('isreject' . $i) == 0) {
                $horizant_text = "";
                $horizantal = "4";
                if (@$this->input->post('horizantal' . $i) == 'on') {
                    $horizantal = '1';
                    $multi_cc_mail .= ",r&dlpo@medhaindia.com";
                    $horizant_text = " and forwarded to LPO team";
                }
                $array_update = array('hodapproved' => '3', 'final_date' => date('Y-m-d H:i:s'), 'horizantal' => $horizantal); //print_r($array_update);
                $getpartList = $this->qcc_model->cipApprove($array_update, $this->input->post('regid' . $i));


                $from = $this->employeedetails->getMailId($this->session->userdata("user_id"));
                $to = $this->employeedetails->getMailId($getFields->empcode);
                //$from="srikanth_p@medhaindia.com";   
                //$to="srikanth_p@medhaindia.com";
                $subject = '';
                $subject = 'CIP Approved - ' . $getFields->regid;
                $bcc = '';
                $cc = $multi_cc_mail;
                $body = '';
                $body .= '<html><body>';
                $body .= '<i>Dear Associate,</i><br /></br>';
                $body .= 'The below CIP approved' . $horizant_text . '.</br>';
                $body .= $global_body;
                $body .= '<br>Regards,<br>';
                $body .= '<em>' . $this->employeedetails->getName($this->session->userdata("user_id")) . '</em>';
                $body .= '</body></html>';
                $mailArray = array('from' => $from, 'to' => $to, 'cc' => $cc, 'bcc' => $bcc, 'subject' => $subject, 'body' => $body);
                if (!empty($to)) {
                    $this->utilities->sendingmail($mailArray);
                }
                //print_r($mailArray);
                unset($to, $cc, $bcc, $subject, $body);

            }
            if ($this->input->post('approve' . $i) == 'on' && $this->input->post('isreject' . $i) == 1) {



                $array_update = array('hodapproved' => '4', 'final_date' => date('Y-m-d H:i:s'), 'horizantal' => '4', 'comment' => $this->input->post('prs_comment' . $i));//print_r($post_update);
                $getpartList = $this->qcc_model->cipApprove($array_update, $this->input->post('regid' . $i));



                $from = $this->employeedetails->getMailId($this->session->userdata("user_id"));
                $to = $this->employeedetails->getMailId($getFields->empcode);
                //$from="srikanth_p@medhaindia.com";   
                //$to="srikanth_p@medhaindia.com";
                $subject = '';
                $subject = 'CIP Rejected - ' . $getFields->regid;
                $bcc = '';
                $cc = $multi_cc_mail;
                $body = '';
                $body .= '<html><body>';
                $body .= '<i>Dear Associate,</i><br /></br>';
                $body .= 'The below CIP rejected due to reason <b>' . $this->input->post('prs_comment' . $i) . '</b></br>';
                $body .= $global_body;
                $body .= '<br>Regards,<br>';
                $body .= '<em>' . $this->employeedetails->getName($this->session->userdata("user_id")) . '</em>';
                $body .= '</body></html>';
                $mailArray = array('from' => $from, 'to' => $to, 'cc' => $cc, 'bcc' => $bcc, 'subject' => $subject, 'body' => $body);
                if (!empty($to)) {
                    $this->utilities->sendingmail($mailArray);
                }
                //print_r($mailArray);
                unset($to, $cc, $bcc, $subject, $body);


            }
            if ($this->input->post('approve' . $i) == 'on' && $this->input->post('isreject' . $i) == 2) {



                $array_update = array('hodapproved' => '5', 'final_date' => date('Y-m-d H:i:s'), 'comment' => $this->input->post('prs_comment' . $i));//print_r($post_update);
                $getpartList = $this->qcc_model->cipApprove($array_update, $this->input->post('regid' . $i));

                $from = $this->employeedetails->getMailId($this->session->userdata("user_id"));
                $to = $this->employeedetails->getMailId($getFields->empcode);
                //$from="srikanth_p@medhaindia.com";   
                //$to="srikanth_p@medhaindia.com";
                $subject = '';
                $subject = 'CIP Review - ' . $getFields->regid;
                $bcc = '';
                $cc = '';
                $body = '';
                $body .= '<html><body>';
                $body .= '<i>Dear Associate,</i><br /></br>';
                $body .= 'The below CIP forwarded to review please find the comments <b>' . $this->input->post('prs_comment' . $i) . '</b></br>';
                $body .= $global_body;
                $body .= '<br>Regards,<br>';
                $body .= '<em>' . $this->employeedetails->getName($this->session->userdata("user_id")) . '</em>';
                $body .= '</body></html>';
                $mailArray = array('from' => $from, 'to' => $to, 'cc' => $cc, 'bcc' => $bcc, 'subject' => $subject, 'body' => $body);
                if (!empty($to)) {
                    $this->utilities->sendingmail($mailArray);
                }
                //print_r($mailArray);
                unset($to, $cc, $bcc, $subject, $body);

            }
        }
        redirect('inbox/qcc/cip_list_show');
    }
    function uploadsoftcopy()
    {


        $data['title'] = "QCC";
        $data['empcode'] = $this->session->userdata("user_id");
        $data['employeedetails'] = $this->employeedetails->getEmployeeName($this->session->userdata("user_id"));
        $data['navigationmenu'] = $this->navigationmenu->navigationTabs();
        $titleData['title'] = "ECM";
        $user_id = $this->session->userdata("user_id");

        $maindata = $this->qcc_model->getalldatanew($user_id);
        //   echo $this->db->last_query();

        $arr['records'] = @count($maindata);

        $i = 1;
        $approve_status = '';
        $main_data = '';

        foreach ($maindata as $list) {
            $check_db = $this->db->query("select * from `user_master` where `empcode`='" . $list->empcode . "'  and `crnt_sts`=1 ");
            $check_num = $check_db->num_rows();
            if ($check_num != "" || $check_num != "0") {
                $disbled = '';
                $approve_status = '<input type="file" title="Approve" size="5" onClick="" name="filename' . $i . '" >
                    <!--<input type="hidden" value="2"  title="Reject" onClick="getReasonBox(' . $i . ',2)" name="approve' . $i . '" ' . $disbled . '>-->
                    ';

                $catname = array();
                $catlist = explode(',', $list->improvement_category);
                if (in_array('1', $catlist)) {
                    $catname1 = 'productivity  ';
                    array_push($catname, $catname1[0]);
                }
                if (in_array('2', $catlist)) {
                    $catname1 = 'quality  ';
                    array_push($catname, $catname1[0]);
                }
                if (in_array('3', $catlist)) {
                    $catname1 = 'cost saving  ';
                    array_push($catname, $catname1[0]);
                }
                if (in_array('4', $catlist)) {
                    $catname1 = 'delivery  ';
                    array_push($catname, $catname1[0]);
                }
                if (in_array('5', $catlist)) {
                    $catname1 = 'morale  ';
                    array_push($catname, $catname1[0]);
                }
                if (in_array('6', $catlist)) {
                    $catname1 = 'safety  ';
                    array_push($catname, $catname1[0]);
                }
                $catvalues = join(',', $catname);
                if ($list->tool == 1) {
                    $tools = "QCC";
                } elseif ($list->tool == 2) {
                    $tools = "RIW";
                } else {
                    $tools = "OTHERS";
                }
                $main_data .= "<tr><input type='hidden' name='records' value='" . $arr['records'] . "' style='width:20px' readonly >
                                <input type='hidden'  id='regid" . $i . "' name='regid" . $i . "' value='" . $list->regid . "' />
                <td>" . $list->regid . "</td>
                <td>" . $list->regno . "</td>
                <td>" . $this->employeedetails->getName($list->empcode) . "</td>
                <td>" . $list->title . "</td>
                <td>" . $list->improvement . "</td>
                <td>" . $list->justification . "</td>
                <td>" . strtoupper($catvalues) . "</td>
                <td>" . $tools . "</td>
                <td>" . $approve_status . "</td>
                 </tr>";

                $i++;
            }
        }


        $arr['main_list'] = $main_data;



        $this->load->view('header', $data);
        $this->load->view('title', $titleData);
        $this->load->view('inbox/qcc_userview', $arr);
        $this->load->view('footer');

    }
    function setApprovenew()
    {

        //print_r($_POST);


        $records = $this->input->post('records');
        $user_id = $this->session->userdata("user_id");

        //@$_FILES['attachment'.$i]['name']
        $approve_status = '';
        for ($i = 1; $i <= $records; $i++) {
            if (@$_FILES['filename' . $i]['name'] != '') { //echo "hello";
                $pdfpath = getcwd() . '/public/LPO';
                $field_name = "filename" . $i;
                //if(@$_FILES['filename']['name']!=''){

                //first file  upload code  
                $config['upload_path'] = $pdfpath;
                $config['allowed_types'] = '*';
                $this->load->library('upload', $config);
                $this->upload->initialize($config);
                $this->upload->do_upload($field_name);
                $file_data = $this->upload->data();
                $approve_status = $file_data['file_name'];
                //$newfilename=$_FILES['attachment']['name'];
                //$filetext=  array_pop(explode(".",$newfilename));
                //$filename=time().".".$filetext;
                //$config['file_name']=$filename;
                //print_r($_FILES);
                //}
                // $approve_status=$this->input->post('approve'.$i); 
                $ack = $this->input->post('regid' . $i);
                //$regno=$this->utilities->getColMax1('regno','qcc_registration','',false,false);
                $array = array('filename' => $approve_status, 'isapproved' => 1);


                //print_r($array);
                // echo $ack;

                $this->qcc_model->setApprove($array, $ack);

                $getDetails = $this->qcc_model->getlist($ack);
                foreach ($getDetails as $new)
                    $user_id = $this->session->userdata("user_id");
                // if($user_id==901698){$copy=','.$this->employeedetails->getMailId(904366);}
                // else{
                $copy = ',' . $this->employeedetails->getMailId(901698);
                // }
                $urname = $this->employeedetails->getMailId($user_id);
                $from = $this->employeedetails->getMailId(901698);
                $to = $this->employeedetails->getMailId($new->empcode);

                //$from="srikanth_p@medhaindia.com";   
                //$to="srikanth_p@medhaindia.com";
                $subject = '';
                $subject = 'Registration Number Alloted - ' . $new->regno;
                $bcc = '';
                //$cc='';
                $cc = $this->employeedetails->getMailId($new->hod) . "," . $from . "," . $urname . $copy;
                $body = '';
                $body .= '<html><body style="background-color: #e3e3e3; ">';
                $body .= '<i>Dear Associate,</i><br /></br>';
                $body .= 'Registration of your project is completed in MOS';
                $body .= '<br /><br />
                    <table border="1" cellpadding="0" cellspacing="0">
                    <tr style="background-color: white;"><td><b>Emp Name</b></td><td>' . $this->employeedetails->getName($new->empcode) . '</td></tr>
                    <tr style="background-color: white;"><td><b>Title</b></td><td>' . $new->title . '</td></tr>
                    <tr style="background-color: white;"><td><b>Theme</b></td><td>' . $new->improvement . '</td></tr>';

                $body .= '</table>';
                $body .= '</br>';
                $body .= '<br>Thanks & Regards,<br>';
                $body .= '<em>' . $this->employeedetails->getName($user_id) . '</em>';
                $body .= '</body></html>';
                $mailArray = array('from' => $from, 'to' => $to, 'cc' => $cc, 'bcc' => $bcc, 'subject' => $subject, 'body' => $body);
                //print_r($mailArray);
                if (!empty($to)) {
                    //$this->utilities->sendingmail($mailArray);
                }
                unset($to, $cc, $bcc, $subject, $body);
            }

        }

        redirect('inbox/qcc/uploadsoftcopy');
    }
}

/* End of file welcome.php */
/* Location: ./application/controllers/welcome.php */