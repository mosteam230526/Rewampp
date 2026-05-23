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
class drawing extends CI_Controller
{
    //put your code here
    function __construct()
    {
        die();
        parent::__construct();
        $this->load->model('employeedetails', "", true);
        $this->load->model('inbox/leavedetails', "", true);
        $this->load->model('inbox/nns_details', "", true);
        $this->load->model('inbox/maintainace_model', "", true);
        $this->load->model('inbox/workshop_model', "", true);
        $this->load->model('inbox/lommodel', "", true);
        $this->load->model('inbox/qcc_model', "", true);
        $this->load->model('inbox/drawing_master', "", true);
        $this->load->library('utilities');
        $this->load->library('form_validation');
        $this->load->library('navigationmenu');
        $this->load->library('session');
        $this->load->model('inbox/header_model');
    }

    function index()
    {
        // echo "Demo";exit;
        $data['title'] = "Drawing No Generation";
        $data['empcode'] = $this->session->userdata("user_id");
        $data['employeedetails'] = $this->employeedetails->getEmployeeName($this->session->userdata("user_id"));
        $data['empDept'] = $this->employeedetails->getDept($this->session->userdata("user_id"));
        $data['navigationmenu'] = $this->navigationmenu->navigationTabs();
        $this->load->view('header', $data);

        $titleData['title'] = "Drawing No Generation";
        $this->load->view('title', $titleData);
        $nav_tools['tr'] = "";
        $nav_tools['empcode'] = $this->session->userdata("user_id");//storage
        $nav_tools['empname'] = $this->employeedetails->getName($this->session->userdata("user_id"));
        $nav_tools['empdept'] = $this->employeedetails->getDept($this->session->userdata("user_id"));
        $array = array('0' => 'red', '1' => 'blue', '2' => 'green', '3' => 'yellow');
        $nav_tools['path'] = 'D:';
        //$name=$this->uri->uri_to_assoc(n);
        //$this->uri->uri
        //print_r($array);
        $AssRole = $this->employeedetails->getAssRole($this->session->userdata("user_id"));
        $getcode = $this->employeedetails->getDeptCode($this->session->userdata("user_id")); //$role=="HEAD" || $role=="MD" || $role=="DR" || $role=="CHAI"
        if (($getcode == '1207' || $getcode == '1224' || $getcode == '1205' || $getcode == '1238' || $getcode == '1208' || $getcode == '1221' || $getcode == '1225' || $getcode == '1104' || $getcode == '1324' || $getcode == '1212' || $getcode == '1211' || $getcode == '1307' || $getcode == '1318' || $getcode == '1319' || $getcode == '1320') && ($AssRole != 'HEAD' && $AssRole != 'MD' && $AssRole != 'DR' && $AssRole != 'CHAI')) {
            $this->load->view('drawing_noenrty', $nav_tools);
        } else {
            $this->load->view('error');
        }
        $this->load->view('footer');
    }
    function insertentry()
    {   //exit();    
        $unit_no = $this->utilities->getColMax1('unit_no', 'drawing_entry', '', false, false);
        $drawingname = $this->input->post('drawingname');
        $projectid = $this->input->post('projectname');
        $category = $this->input->post('category');
        $size = $this->input->post('size');
        $stdpart = $this->input->post('stdpart');
        $subass = $this->input->post('subass');
        for ($i = 0; $i < $subass; $i++) {
            $new = $this->drawing_master->getprojectname($projectid[$i]);
            foreach ($new as $values)
                $new1 = $this->drawing_master->categorycode($category[$i]);
            foreach ($new1 as $values1)
                if ($size[$i] == "A") {
                    $type = "A4";
                } elseif ($size[$i] == "B") {
                    $type = "A3";
                } elseif ($size[$i] == "C") {
                    $type = "A2";
                } elseif ($size[$i] == "D") {
                    $type = "A1";
                } else {
                    $type = "A0";
                }
            $post_array = array(
                'unit_no' => $unit_no,
                'drawingname' => $drawingname[$i],
                'projectid' => $projectid[$i],
                'projectname' => $values->project,
                'category' => $category[$i],
                'size' => $type,
                'sizetype' => $size[$i],
                'stdpart' => $stdpart[$i],
                'sapcode' => $values1->code,
                'dept' => $this->employeedetails->getDeptCode($this->session->userdata("user_id")),
                'empcode' => $this->session->userdata("user_id"),
                'saveddate' => date('Y-m-d H:i:s'),
                'version_no' => 'V0',
                'release_no' => 'R0'
            );
            //print_r($post_array);
            $insert = $this->drawing_master->insertNtry($post_array);
            //$insert=1;
            $format = substr($values->project, 1, 1) . substr($values->project, 3, strlen($values->project));
            if ($insert > 9999) {
                $insert = $insert;
            } else if ($insert > 999) {
                $insert = '0' . $insert;
            } else if ($insert > 99) {
                $insert = '00' . $insert;
            } else if ($insert > 9) {
                $insert = '000' . $insert;
            } else {
                $insert = '0000' . $insert;
            }
            $final = $size[$i] . '-' . $format . '-' . $insert;
            $sapfinal = '5' . '-' . $insert . '-' . $values1->code;
            $update_array = array('final' => $final, 'sapfinal' => $sapfinal);
            //print_r($update_array);
            $update = $this->drawing_master->updateseries($update_array, $insert);
        }
        redirect('drawing/index/' . $unit_no);
    }

    function drawingrelease()
    {
        $data['title'] = "Drawing Release";
        $data['empcode'] = $this->session->userdata("user_id");
        $data['employeedetails'] = $this->employeedetails->getEmployeeName($this->session->userdata("user_id"));
        $data['empDept'] = $this->employeedetails->getDept($this->session->userdata("user_id"));
        $data['navigationmenu'] = $this->navigationmenu->navigationTabs();
        $this->load->view('header', $data);

        $titleData['title'] = "Drawing Release";
        $this->load->view('title', $titleData);

        $nav_tools['tr'] = "";
        $nav_tools['history'] = "";
        $nav_tools['empcode'] = $this->session->userdata("user_id");//storage
        $nav_tools['empname'] = $this->employeedetails->getName($this->session->userdata("user_id"));
        $nav_tools['empdept'] = $this->employeedetails->getDept($this->session->userdata("user_id"));

        if ($this->input->post('fromdate') != '') {
            $nav_tools['fromdate'] = $this->utilities->getDateTextField('fromdate', $this->utilities->getDateFormat($this->input->post('fromdate'), "-", "-"));
        } else {
            $nav_tools['fromdate'] = $this->utilities->getDateTextField('fromdate', '');
        }
        if ($this->input->post('todate') != '') {
            $nav_tools['todate'] = $this->utilities->getDateTextField('todate', $this->utilities->getDateFormat($this->input->post('todate'), "-", "-"));
        } else {
            $nav_tools['todate'] = $this->utilities->getDateTextField('todate', '');
        }
        $nav_tools['project'] = $this->utilities->selectionBox(
            array(
                'select_name' => 'project',
                'select_id' => 'project',
                'select_width' => 150,
                'select_size' => 3,
                'select_multiple' => false,
                'tables' => array(0 => 'projects'),
                'table_fields' => array(
                    array('projects', 'project_no'),
                    array('projects', 'project')
                ),
                'default_condition' => 'projects.`delete1`="0"  and projects.`ecm_sts`="ECM" and SUBSTR(`link`,3,1) = "1" ',
                'condition' => ' ',
                'order_by' => array(array('projects', 'project', 'ASC')),
                'search' => false,
                'search_fields' => '',
                'selected_value' => '',
                'debug' => false,
                'required' => ''
            )
        );
        $nav_tools['category'] = $this->utilities->selectionBox(
            array(
                'select_name' => 'category',
                'select_id' => 'category',
                'select_width' => 150,
                'select_size' => 3,
                'select_multiple' => false,
                'tables' => array(0 => 'drawing_category'),
                'table_fields' => array(
                    array('drawing_category', 'category'),
                    array('drawing_category', 'categoryname')
                ),
                'default_condition' => 'drawing_category.`delete`="0"',
                'condition' => ' ',
                'order_by' => array(array('drawing_category', 'categoryname', 'ASC')),
                'search' => false,
                'search_fields' => '',
                'selected_value' => '',
                'debug' => false,
                'required' => ''
            )
        );

        $norecords = 0;
        $empcode = $this->session->userdata("user_id");

        $ass_role = $this->employeedetails->getAssRole($this->session->userdata("user_id"));

        //        $rep_role=$this->drawing_master->emprole($empcode);
//        foreach($rep_role as $rep_role_list); 
//        if($rep_role_list->ass_role=="TL"){
//                $tl_role=$this->drawing_master->emprole($rep_role_list->empcode);
//                foreach($tl_role as $tl_role_list); 
//                $nav_tools['select']=$tl_role_list->empcode;
//                $reporting_to=$this->drawing_master->reporting($tl_role_list->department,$tl_role_list->ass_role);
//                $rep=array();
//                foreach($reporting_to as $reporting_to_list){ array_push($rep, $reporting_to_list->empcode);
//                array_push($rep, $this->employeedetails->getName($reporting_to_list->empcode));
//                }
//        }
//        else
//        {
//                $nav_tools['select']=$rep_role_list->empcode;
//                $reporting_to=$this->drawing_master->reporting($rep_role_list->department,$rep_role_list->ass_role);
//                $rep=array();
//                foreach($reporting_to as $reporting_to_list){ array_push($rep, $reporting_to_list->empcode);
//                array_push($rep, $this->employeedetails->getName($reporting_to_list->empcode));  
//                }
//        }
//        $nav_tools['rep']=$rep;

        //All Engineer's list

        $rep = array();
        $rep_role = $this->drawing_master->engineers();
        $nav_tools['rep'] = "<option value=''>--select--</option>";
        foreach ($rep_role as $rep_role_list) {
            $nav_tools['rep'] .= "<option value='" . $rep_role_list->empcode . "'>" . $this->employeedetails->getName($rep_role_list->empcode) . "</option>";
        }

        //$ass_role='GL';

        if ($ass_role == "TG" || $ass_role == "TG") {
            $nav_tools['field'] = "createrstatus"; //hidden field in view
            $createrstatus = "createrstatus";


            $listofemployes = $this->drawing_master->getemps($this->session->userdata("user_id"));
            $varemps = array();
            foreach ($listofemployes as $emps) {
                array_push($varemps, $emps->empcode);
            }
            $mgr = join(',', $varemps);


            $getAdminList = $this->drawing_master->getDetails($empcode); //to get all records based on emp code
            $i = 1;
            //foreach display of query
            foreach ($getAdminList as $list) {
                //hideing formrights to checkboxs
                if ($list->createrstatus == 1) {
                    $createrstatus = "checked";
                    $che_disable = "disabled";
                } else {
                    $createrstatus = "unchecked";
                    $che_disable = "";
                }
                if ($list->checkerstatus == 1) {
                    $checkerstatus = "checked";
                    $disable = "disabled";
                } else {
                    $checkerstatus = "unchecked";
                    $disable = "";
                }
                if ($list->approverstatus == 1) {
                    $approverstatus = "checked";
                    $totdis1 = "";
                } else {
                    $approverstatus = "unchecked";
                    $totdis1 = "disabled";
                }
                if ($list->totstatus == 1) {
                    $totstatus = "checked";
                    $totdis = "disabled";
                } else {
                    $totstatus = "unchecked";
                    $totdis = "";
                }

                //to upload file if cond,to view file else cond

                if ($list->empcode == $this->session->userdata("user_id") && $list->createrstatus == 0) {
                    $field1 = "<input type='file' id='finallinkone" . $i . "' hidden='' name='finallinkone" . $i . "' onchange='enableone(this.parentNode.parentNode.rowIndex);'   value='' " . $che_disable . " />
                    <input type='button' id='finalkone" . $i . "'  name='finalone" . $i . "' value='Browse' " . $che_disable . "  onclick='callfileone(this.parentNode.parentNode.rowIndex);'/>";
                    $field2 = "<input type='file' id='finallinktwo" . $i . "' hidden='' onchange='enabletwo(this.parentNode.parentNode.rowIndex);' name='finallinktwo" . $i . "'   value='' " . $che_disable . " />
                    <input type='button' id='finalktwo" . $i . "' name='finalktwo" . $i . "' value='Browse' " . $che_disable . " onclick='callfiletwo(this.parentNode.parentNode.rowIndex);'/>";

                } else {
                    $field1 = "<a title='$list->finallinkone' href='" . base_url() . "/index.php/drawing/downloadfile/" . $list->drawingid . "'>" . substr(strtolower($list->finallinkone), 0, 30) . "</a>";
                    $field2 = "<a title='$list->finallinktwo' href='" . base_url() . "/index.php/drawing/downloaddwg/" . $list->drawingid . "'>" . substr(strtolower($list->finallinktwo), 0, 30) . "</a>";
                }
                $nav_tools['tr'] .= "<tr><style>input[type=file]{width :300px;}</style>
                <td>" . $list->unit_no . "&nbsp;&nbsp;&nbsp;&nbsp;<a  href='" . base_url() . "/index.php/drawing/drawingedit/" . $list->drawingid . "/" . $ass_role . "'>Edit</a></td>
                <td><a title='$list->drawingname' class='fancybox fancybox.ajax' href='" . base_url() . "/index.php/drawing/history/" . $list->drawingid . "'>" . substr($list->drawingname, 0, 40) . "</a></td>
                <!--<td  >" . $list->drawingname . "</td>--> 
                <td>" . $list->projectname . "</td>        
                <td>" . $list->size . "</td>
                <td>" . $list->stdpart . "</td>
                <td>" . $list->final . "</td>
                <td>" . $list->sapfinal . "</td>
                <td><input type='hidden' id='drawingid' name='drawingid[]' value='" . $list->drawingid . "' /><input type='hidden' id='empcode' name='empcode[]' value='" . $list->empcode . "' /><input type='hidden' id='version_no' name='version_no[]' value='" . $list->version_no . "' /><input type='hidden' id='release_no' name='release_no[]' value='" . $list->release_no . "' />"
                    . "<input type='hidden' id='isupload" . $i . "' name='isupload[]' value='" . $list->uploadeduser . "' />"
                    . "<input type='hidden' id='filechecked" . $i . "' name='filechecked[]' value='0' />"
                    . "<input type='checkbox' id='check" . $i . "' name='check" . $i . "' " . $createrstatus . " disabled " . $disable . " " . $che_disable . "  /></td>
                
                <td><input type='text'   id='comment" . $i . "' name='comment[]'   />                
                <script>
                $(document).ready(function(){ 
                        $('#check'+" . $i . ").change(function()
                        { 
                        if($(this).is(':checked')){ $('#filechecked'+" . $i . ").val(1); }
                        else{ $('#filechecked'+" . $i . ").val(0); }
                        });                       
                });
                </script>
                <td>$field1</td>
                <td>$field2</td>
                <script>  
                     function callfileone(val){ //var val=val+1;
                                                 $('#finallinkone'+val).click();       
                                              }
                     function callfiletwo(val){ //var val=val+1;
                                                $('#finallinktwo'+val).click();
                                              }
                     function enableone(val){ //var val=val+1; 
                                var color=document.getElementById('finalkone'+val);
                                color.style.backgroundColor='lightgreen';
                                            if(document.getElementById('finallinktwo'+val).value !='' || $('#isupload'+val).val() == 1)
                                                    {
                                               $('#check'+val).attr('checked',true);
                                               $('#check'+val).attr('disabled',false);
                                               $('#filechecked'+val).val(1);
                                                    }
                                            }
                     function enabletwo(val){ //var val=val+1; 
                                var color=document.getElementById('finalktwo'+val);
                                color.style.backgroundColor='lightgreen';
                                if(document.getElementById('finallinkone'+val).value !='' || $('#isupload'+val).val() == 1)
                                    {
                                               $('#check'+val).attr('checked',true);
                                               $('#check'+val).attr('disabled',false);
                                               $('#filechecked'+val).val(1); 
                                     }
                                            }
                </script> 
                <td>" . $list->version_no . "</td>
                <td>" . $list->release_no . "</td>
                <td><input type='checkbox' id='tot" . $i . "' name='tot[]' " . $totstatus . " " . $totdis . " " . $totdis1 . "  /><input type='hidden'  id='ischecked" . $i . "' name='ischecked[]' value='0' /></td>
                <script>
                $(document).ready(function(){ 
                        $('#tot'+" . $i . ").change(function()
                            {
                        if($(this).is(':checked')){ $('#ischecked'+" . $i . ").val(1); }
                        else{ $('#ischecked'+" . $i . ").val(0); }
                            });                       
                });
                </script>                 
</tr>";

                $i++;
            } //end of foreach

            $getcode = $this->employeedetails->getDeptCode($this->session->userdata("user_id"));
            if ($getcode == '1207' || $getcode == '1224' || $getcode == '1205' || $getcode == '1238' || $getcode == '1208' || $getcode == '1221' || $getcode == '1225' || $getcode == '1104' || $getcode == '1324' || $getcode == '1212' || $getcode == '1211' || $getcode == '1307' || $getcode == '1318' || $getcode == '1319' || $getcode == '1320') {
                $this->load->view('createrrelease', $nav_tools);
            } else {
                $this->load->view('error');
            }


        } //end of tm/tl if cond

        //if($ass_role=="GL" || $ass_role=="TM" || $ass_role=="TL")
        if (
            ($ass_role == "GL" || $ass_role == "TM" || $ass_role == "TL") && $this->uri->segment(5) != '1' && $this->session->userdata("user_id") != '901170' && $this->session->userdata("user_id") != '900014'
            && $this->session->userdata("user_id") != '902553' && $this->session->userdata("user_id") != '900472' && $this->session->userdata("user_id") != '900502'
            && $this->session->userdata("user_id") != '900507' && $this->session->userdata("user_id") != '900486' && $this->session->userdata("user_id") != '900312'
        ) {

            $nav_tools['field'] = "checkerstatus"; //hidden field in view
            $createrstatus = "createrstatus"; //cond passing in quert db
            $checkerstatus = "checkerstatus"; //cond passing in quert db

            //getting emp's under GL

            $listofemployes = $this->drawing_master->getemps($this->session->userdata("user_id"));
            $varemps = array();
            foreach ($listofemployes as $emps) {
                array_push($varemps, $emps->empcode);
            }
            $mgr = join(',', $varemps);


            $getAdminList = $this->drawing_master->getalldata($mgr, $createrstatus, $checkerstatus); //to get all records under gl  from db

            $i = 1;
            foreach ($getAdminList as $list) {
                //hideing formrights to checkboxs 
                if ($list->createrstatus == 1) {
                    $createrstatus = "checked";
                    $checkerdis = "";
                    $checkerdis1 = "disabled";
                    $hidden = "";
                } else {
                    $createrstatus = "unchecked";
                    $checkerdis = "disabled";
                    $checkerdis1 = "";
                    $hidden = "hidden";
                }
                if ($list->checkerstatus == 1) {
                    $checkerstatus = "checked";
                    $disable = "disabled";
                } else {
                    $checkerstatus = "unchecked";
                    $disable = "";
                }
                if ($list->empcode == $this->session->userdata("user_id")) {
                    $gldisable = "disabled";
                } else {
                    $gldisable = "";
                }
                if ($list->approverstatus == 1) {
                    $approverstatus = "checked";
                    $totdis1 = "";
                } else {
                    $approverstatus = "unchecked";
                    $totdis1 = "disabled";
                }
                if ($list->totstatus == 1) {
                    $totstatus = "checked";
                    $totdis = "disabled";
                } else {
                    $totstatus = "unchecked";
                    $totdis = "";
                }
                if ($list->empcode == $this->session->userdata("user_id")) {
                    $totemp = "";
                } else {
                    $totemp = "disabled";
                }

                // 04-04-2019
                if (empty($list->pre) && empty($list->pri) && empty($list->top)) {
                    $d = 'NA';
                } else {

                    $d = $this->drawing_master->finishData1($list->pre);
                    $d = @$d[0]->categoryname;

                    $d = $this->drawing_master->finishData2($list->pri);
                    $d = @$d[0]->categoryname;

                    $d = $this->drawing_master->finishData3($list->top);
                    $d = @$d[0]->categoryname;
                }
                //to upload file if cond,to view file else cond
                if ($list->empcode == $this->session->userdata("user_id") && $list->createrstatus == 0) {
                    $field1 = "<input type='file' id='finallinkone" . $i . "' style='display:none;' name='finallinkone" . $i . "' onchange='enableone(this.parentNode.parentNode.rowIndex);'  value='' " . $checkerdis1 . " />
                    <input type='button' id='finalkone" . $i . "'  name='finalone" . $i . "' value='Browse'  " . $checkerdis1 . " onclick='callfileone(this.parentNode.parentNode.rowIndex);'/><span id='name_file_one" . $i . "'></span>";
                    $field2 = "<input type='file' id='finallinktwo" . $i . "' style='display:none;' onchange='enabletwo(this.parentNode.parentNode.rowIndex);' name='finallinktwo" . $i . "'   value='' " . $checkerdis1 . " />
                <input type='button' id='finalktwo" . $i . "' name='finalktwo" . $i . "' value='Browse'  " . $checkerdis1 . " onclick='callfiletwo(this.parentNode.parentNode.rowIndex);'/><span id='name_file_two" . $i . "'></span>";
                    $hide_dd = "NA";
                    if ($list->category == 375 || $list->category == 374 || $list->category == 373) {
                        $hide_dd = "hidden";
                    }

                    $field3 = "<input type='file' id='finallinkthree" . $i . "' style='display:none;' name='finallinkthree" . $i . "' onchange='enablethree(this.parentNode.parentNode.rowIndex);'  value='' " . $checkerdis1 . " />
                    <input type='button' id='finalkthree" . $i . "'  name='finalkthree" . $i . "' value='Browse'  " . $checkerdis1 . " " . @$hide_dd . " onclick='callfilethree(this.parentNode.parentNode.rowIndex);'/><span id='name_file_three" . $i . "'></span>";

                    if ($list->category == 375 || $list->category == 374 || $list->category == 373) {
                        $field3 = "NA";
                    }

                } else {
                    if ($list->release_no == "R0") {
                        $revno = "00";
                    } else {
                        $revno = $list->release_no;
                    }
                    $dn1 = $list->drawingid . " " . substr($list->projectname, 1, 1) . substr($list->projectname, 3, strlen($list->projectname)) . " " . $list->sizetype . " " . "rev" . $revno;
                    $field1 = "<a title='$dn1' " . $hidden . "  href='" . base_url() . "/index.php/drawing/downloadfile/" . $list->drawingid . "'>" . $dn1 . "</a>";
                    $field2 = "<a title='$dn1' " . $hidden . " href='" . base_url() . "/index.php/drawing/downloaddwg/" . $list->drawingid . "'>" . $dn1 . "</a>";
                    $field3 = "NA";
                    if (!empty($list->finallinkthree)) {
                        $field3 = "<a title='$dn1' " . $hidden . " href='" . base_url() . "/index.php/drawing/downloaddd/" . $list->drawingid . "'>" . $dn1 . "</a>";
                    }
                }
                $sap_cat = $list->sapfinal;
                if ($list->category == 375 || $list->category == 374 || $list->category == 373) {
                    $sap_cat = "NA";
                }
                $nav_tools['tr'] .= "<tr>
                <td>" . $list->unit_no . "&nbsp;&nbsp;&nbsp;&nbsp;<a  href='" . base_url() . "/index.php/drawing/drawingedit/" . $list->drawingid . "/" . $ass_role . "'></a></td>
                <td><a title='$list->drawingname' class='fancybox fancybox.ajax' href='" . base_url() . "/index.php/drawing/history/" . $list->drawingid . "'>" . $list->drawingname . "</a></td> 
                <td>" . $list->projectname . "</td>        
                <td>" . $list->size . "</td>
                <td>" . $list->stdpart . "</td>
                <td>" . $list->final . "</td>
                 <td>" . $d . "</td>
                <td>" . @$sap_cat . "</td> 
                <td><input type='hidden' id='drawingid' name='drawingid[]' value='" . $list->drawingid . "' /><input type='hidden' id='empcode' name='empcode[]' value='" . $list->empcode . "' /><input type='hidden' id='version_no' name='version_no[]' value='" . $list->version_no . "' /><input type='hidden' id='release_no' name='release_no[]' value='" . $list->release_no . "' />"
                    . "<input type='hidden' id='isupload" . $i . "' name='isupload[]' value='" . $list->uploadeduser . "' />"
                    . "<input type='hidden' id='filechecked" . $i . "' name='filechecked[]' value='0' />"
                    . "<input type='checkbox'  id='check" . $i . "' name='check[]' disabled " . $createrstatus . " " . $checkerdis1 . "  />"
                    . "<input type='hidden'  id='glchecked" . $i . "' name='glchecked[]' value='0' /></td>
                <td><input type='checkbox' id='checker" . $i . "' name='checker" . $i . "' " . $checkerstatus . " " . $disable . " " . $checkerdis . "  " . $gldisable . " /></td>
                <td><input type='text'   id='comment" . $i . "' name='comment[]'   /></td>
                    
       <!--<script src='" . base_url() . "public/inbox/js/jquery-1.10.1.min.js' ></script>
       <link href='" . base_url() . "public/inbox/css/jquery.tablescroll.css' rel='stylesheet' />
       <script src='" . base_url() . "public/inbox/js/jquery.tablescroll.js' ></script>
       <script src='" . base_url() . "public/inbox/js/jquery.min.js' ></script>
       <script src='" . base_url() . "public/inbox/js/jquery.freezeheader.js' ></script>-->
                <script>
                $(document).ready(function(){ 
                        $('#check'+" . $i . ").change(function()
                            {
                        if($(this).is(':checked')){ $('#filechecked'+" . $i . ").val(1); }
                        else{ $('#filechecked'+" . $i . ").val(0); }
                            });  
                        $('#checker'+" . $i . ").change(function(){
                        if($(this).is(':checked')){ $('#glchecked'+" . $i . ").val(1); }
                        else{ $('#glchecked'+" . $i . ").val(0); } 
                            });
                });
                </script>                
               
                <td>$field1</td>
                <td>$field2</td>
                <td>$field3</td>
                     <script>  
                     function callfileone(val){ //var val=val+1;
                                                 $('#finallinkone'+val).click();       
                                              }
                     function callfiletwo(val){ //var val=val+1;
                                                $('#finallinktwo'+val).click();       
                                              }
                     function callfilethree(val){ //var val=val+1;
                                                $('#finallinkthree'+val).click();       
                                              }
                     function enableone(val){ //var val=val+1; 
                     var color=document.getElementById('finalkone'+val);
                     color.style.backgroundColor='lightgreen';
                                            //if(document.getElementById('finallinktwo'+val).value !='' || $('#isupload'+val).val() == 1)
                                            if(document.getElementById('finallinkone'+val).value !='' || $('#isupload'+val).val() == 1)
                                            {
                                               $('#check'+val).attr('checked',true);
                                               $('#check'+val).attr('disabled',false);
                                               $('#filechecked'+val).val(1);
                                            }
                    $('#name_file_one'+val).html($('#finallinkone'+val).val());
                                             var ext=$('#finallinkone'+val).val().split('.').pop().toLowerCase();
                if($.inArray(ext,['pdf'])==0){
                    return true;
                }else{
                    alert('Only PDF files should upload');
                    //$('#special_ref').val('');
                    //$('#special_ref').focus();
                    //return false;
                } 
                    }
                    function enabletwo(val){ //var val=val+1; 
                    var color=document.getElementById('finalktwo'+val);
                    color.style.backgroundColor='lightgreen';
                    //if(document.getElementById('finallinkone'+val).value !='' || $('#isupload'+val).val() == 1)
                                                if($('#isupload'+val).val() == 1)
                                               {
                                               $('#check'+val).attr('checked',true);
                                               $('#check'+val).attr('disabled',false);
                                               $('#filechecked'+val).val(1); 
                                               }
                    $('#name_file_two'+val).html($('#finallinktwo'+val).val());
                    var ext=$('#finallinktwo'+val).val().split('.').pop().toLowerCase();
                        if($.inArray(ext,['dwg'])==0 || $.inArray(ext,['odg'])==0 || $.inArray(ext,['scm'])==0  || $.inArray(ext,['sch'])==0){
                            return true;
                        }else{
                        alert('Only DWG,ODG,SCM files should upload');
                        }
                    }
                    function enablethree(val){ //var val=val+1; 
                    var color=document.getElementById('finalkthree'+val);
                    color.style.backgroundColor='lightgreen';
                    if($('#isupload'+val).val() == 1)
                                               {
                                               $('#check'+val).attr('checked',true);
                                               $('#check'+val).attr('disabled',false);
                                               $('#filechecked'+val).val(1); 
                                               }
                    $('#name_file_three'+val).html($('#finallinkthree'+val).val());
                    }
                </script>
                <td>" . $list->release_no . "</td>
               <!-- <td>" . $list->release_no . "</td>
                    <td><input type='checkbox' id='tot" . $i . "' name='tot[]' " . $totstatus . " " . $totdis . " " . $totdis1 . "  " . $totemp . " /><input type='hidden'  id='totchecked" . $i . "' name='totchecked[]' value='0' /></td>-->
 <script>
                $(document).ready(function(){ $('#tot'+" . $i . ").change(function(){
                        $('#hidediv').hide();
                        $('#assign_to').empty().append($('<option></option>').val(903916).html('Srikanth Palnati'));
                        
                        if($(this).is(':checked')){  $('#totchecked'+" . $i . ").val(1); }
                        else{ $('#totchecked'+" . $i . ").val(0); } });                       
                });
                </script>
                </tr>";
                $i++;
            } //end of for each

            $getcode = $this->employeedetails->getDeptCode($this->session->userdata("user_id"));
            if ($getcode == '1206' || $getcode == '1111' || $getcode == '1326' || $getcode == '1213' || $getcode == '1207' || $getcode == '1224' || $getcode == '1205' || $getcode == '1238' || $getcode == '1208' || $getcode == '1221' || $getcode == '1225' || $getcode == '1104' || $getcode == '1324' || $getcode == '1212' || $getcode == '1220' || $getcode == '1211' || $getcode == '1307' || $getcode == '1318' || $getcode == '1319' || $getcode == '1320') {
                $this->load->view('inbox/checkerrelease', $nav_tools);
            } else {
                $this->load->view('error');
            }
        } //end of GL Cond

        //if(($ass_role=="HOD") ||  ($this->session->userdata("user_id") =='900014') || ($this->session->userdata("user_id") =='902553') || ($this->session->userdata("user_id") =='900472') || ($this->session->userdata("user_id") =='900507') || ($this->session->userdata("user_id") =='900502') || ($this->session->userdata("user_id") =='900486') || ($this->session->userdata("user_id") =='900312'))
        if ($this->uri->segment(5) == '1' || $ass_role == "HOD") {
            $nav_tools['field'] = "approverstatus";  //hidden field in view
            $createrstatus = "checkerstatus";  //cond passing in quert db
            $checkerstatus = "approverstatus"; //cond passing in quert db

            //getting emp's under HOD
            $listofemployes = $this->drawing_master->getemps($this->session->userdata("user_id"));
            $varemps = array();
            foreach ($listofemployes as $emps) {
                array_push($varemps, $emps->empcode);
            }
            $mgr = join(',', $varemps);

            if ($ass_role == "HOD") {
                $getAdminList = $this->drawing_master->getalldata($mgr, $createrstatus, $checkerstatus);
            } else {
                $getAdminList = $this->drawing_master->getalldata1($mgr, $createrstatus, $checkerstatus);
            } //to get all records under HOD  from db
            $i = 1;
            foreach ($getAdminList as $list) {
                //hideing formrights to checkboxs 
                if ($list->createrstatus == 1) {
                    $createrstatus = "checked";
                    $createrdis = "";
                    $checkerdis1 = "disabled";
                    $hidden = "";
                } else {
                    $createrstatus = "unchecked";
                    $createrdis = "disabled";
                    $checkerdis1 = "";
                    $hidden = "hidden";
                }
                if ($list->checkerstatus == 1) {
                    $checkerstatus = "checked";
                    $checkdis = "";
                } else {
                    $checkerstatus = "unchecked";
                    $checkdis = "disabled";
                }
                if ($list->approverstatus == 1) {
                    $approverstatus = "checked";
                    $disable = "disabled";
                    $totdis1 = "";
                } else {
                    $approverstatus = "unchecked";
                    $disable = "";
                    $totdis1 = "disabled";
                }
                if ($list->totstatus == 1) {
                    $totstatus = "checked";
                    $totdis = "disabled";
                } else {
                    $totstatus = "unchecked";
                    $totdis = "";
                }
                if ($list->empcode == $this->session->userdata("user_id")) {
                    $approveemp = "disabled";
                    $totemp = "";
                } else {
                    $totemp = "disabled";
                    $approveemp = "";
                }

                //to upload file if cond,to view file else cond
                if ($list->empcode == $this->session->userdata("user_id") && $list->createrstatus == 0) {
                    $field1 = "<input type='file'  class='del' id='finallinkone" . $i . "' style='display:none;' name='finallinkone" . $i . "' onchange='enableone(this.parentNode.parentNode.rowIndex);'  value='' " . $checkerdis1 . " />
                    <input type='button' id='finalkone" . $i . "'  name='finalone" . $i . "' value='Browse' " . $checkerdis1 . " onclick='callfileone(this.parentNode.parentNode.rowIndex);'/><span id='name_file_one" . $i . "'></span>";
                    $field2 = "<input type='file' id='finallinktwo" . $i . "' style='display:none;' onchange='enabletwo(this.parentNode.parentNode.rowIndex);' name='finallinktwo" . $i . "'   value='' " . $checkerdis1 . " />
                <input type='button' id='finalktwo" . $i . "' name='finalktwo" . $i . "' value='Browse' " . $checkerdis1 . " onclick='callfiletwo(this.parentNode.parentNode.rowIndex);'/><span id='name_file_two" . $i . "'></span>";
                    $field3 = "<input type='file' id='finallinkthree" . $i . "' style='display:none;' name='finallinkthree" . $i . "' onchange='enablethree(this.parentNode.parentNode.rowIndex);'  value='' " . $checkerdis1 . " />
                    <input type='button' id='finalkthree" . $i . "'  name='finalkthree" . $i . "' value='Browse'  " . $checkerdis1 . " onclick='callfilethree(this.parentNode.parentNode.rowIndex);'/><span id='name_file_three" . $i . "'></span>";
                    if ($list->category == 375 || $list->category == 374 || $list->category == 373) {
                        $field3 = "NA";
                    }
                } else {
                    if ($list->release_no == "R0") {
                        $revno = "00";
                    } else {
                        $revno = $list->release_no;
                    }
                    $dn1 = $list->drawingid . " " . substr($list->projectname, 1, 1) . substr($list->projectname, 3, strlen($list->projectname)) . " " . $list->sizetype . " " . "rev" . $revno;

                    $field1 = "<a title='$dn1' " . $hidden . " href='" . base_url() . "/index.php/drawing/downloadfile/" . $list->drawingid . "'>" . $dn1 . "</a>";
                    $field2 = "<a title='$dn1' " . $hidden . " href='" . base_url() . "/index.php/drawing/downloaddwg/" . $list->drawingid . "'>" . $dn1 . "</a>";
                    $field3 = "NA";
                    if (!empty($list->finallinkthree)) {
                        $field3 = "<a title='$dn1' " . $hidden . " href='" . base_url() . "/index.php/drawing/downloaddd/" . $list->drawingid . "'>" . $dn1 . "</a>";
                    }
                }
                $sap_cat = $list->sapfinal;
                if ($list->category == 375 || $list->category == 374 || $list->category == 373) {
                    $sap_cat = "NA";
                }

                $nav_tools['tr'] .= "<tr>
                <td>" . $list->unit_no . "&nbsp;&nbsp;&nbsp;&nbsp;<a  href='" . base_url() . "/index.php/drawing/drawingedit/" . $list->drawingid . "/" . $ass_role . "'></a></td>
                <td title='$list->drawingname' >
                <!--<a class='fancybox fancybox.ajax' href='" . base_url() . "/index.php/drawing_tot/history/139187/2'>18590</a>-->
                    <a class='fancybox fancybox.ajax' href='" . base_url() . "/index.php/drawing/history/" . $list->drawingid . "'>" . substr($list->drawingname, 0, 40) . "</a></td> 
                <td>" . $list->projectname . "</td>        
                <td>" . $list->size . "</td>
                <td>" . $list->stdpart . "</td>
                <td>" . $list->final . "</td>
                <td>" . @$sap_cat . "</td>
                <td><input type='hidden' id='drawingid' name='drawingid[]' value='" . $list->drawingid . "' /><input type='hidden' id='empcode' name='empcode[]' value='" . $list->empcode . "' /><input type='hidden' id='version_no' name='version_no[]' value='" . $list->version_no . "' /><input type='hidden' id='release_no' name='release_no[]' value='" . $list->release_no . "' />"
                    . "<input type='hidden' id='isupload" . $i . "' name='isupload[]' value='" . $list->uploadeduser . "' />"
                    . "<input type='hidden' id='filechecked" . $i . "' name='filechecked[]' value='0' />"
                    . "<input type='checkbox'  id='check" . $i . "' name='check[]' disabled " . $createrstatus . "  " . $checkerdis1 . "   /></td>
                <td><input type='checkbox' id='approver" . $i . "' name='approver" . $i . "' " . $approveemp . " " . $approverstatus . " " . $disable . " " . $createrdis . " " . $checkdis . "  /><input type='hidden'  id='hodchecked" . $i . "' name='hodchecked[]' value='0' /></td>
                <td><input type='text'   id='comment" . $i . "' name='comment[]'   /></td>                
                <!--<script src='" . base_url() . "public/inbox/js/jquery-1.10.1.min.js' ></script>
       <link href='" . base_url() . "public/inbox/css/jquery.tablescroll.css' rel='stylesheet' />
       <script src='" . base_url() . "public/inbox/js/jquery.tablescroll.js' ></script>
       <script src='" . base_url() . "public/inbox/js/jquery.min.js' ></script>
       <script src='" . base_url() . "public/inbox/js/jquery.freezeheader.js' ></script>-->
                <script>
                $(document).ready(function(){ 
                    $('#check'+" . $i . ").change(function()
                        { //alert(1);
                        //$('#assign_to').attr('required',true);
                     if($(this).is(':checked')){ $('#filechecked'+" . $i . ").val(1); }
                     else{ $('#filechecked'+" . $i . ").val(0); } 
                        });
                    $('#approver'+" . $i . ").change(function()
                        {
                     if($(this).is(':checked')){ $('#hodchecked'+" . $i . ").val(1); }
                     else{ $('#hodchecked'+" . $i . ").val(0); } 
                        });
                });
                </script> 
                <td>$field1</td>
                <td>$field2</td>
                <td>$field3</td>    
                     <script>  
                     function callfileone(val){ //var val=val+1;
                                                 $('#finallinkone'+val).click();       
                                              }
                     function callfiletwo(val){ //var val=val+1;
                                                $('#finallinktwo'+val).click();       
                                              }
                     function callfilethree(val){ //var val=val+1;
                                                $('#finallinkthree'+val).click();       
                                              }
                    function enableone(val){ //var val=val+1; 
                                var color=document.getElementById('finalkone'+val);
                                color.style.backgroundColor='lightgreen';
                                //if(document.getElementById('finallinktwo'+val).value !='' || $('#isupload'+val).val() == 1)
                                if(document.getElementById('finallinkone'+val).value !='' || $('#isupload'+val).val() == 1)
                                {
                                               $('#check'+val).attr('checked',true);
                                               $('#check'+val).attr('disabled',false);
                                               $('#filechecked'+val).val(1);
                                               $('#assign_to').attr('required',true);
                                }
                    $('#name_file_one'+val).html($('#finallinkone'+val).val());
                                var ext=$('#finallinkone'+val).val().split('.').pop().toLowerCase();
                if($.inArray(ext,['pdf'])==0){
                    return true;
                }else{
                    alert('Only PDF files should upload');
                    //$('#special_ref').val('');
                    //$('#special_ref').focus();
                    //return false;
                } 
                                            }
                    function enabletwo(val){ //var val=val+1; 
                                var color=document.getElementById('finalktwo'+val);
                                color.style.backgroundColor='lightgreen';
                                //if(document.getElementById('finallinkone'+val).value !='' || $('#isupload'+val).val() == 1)
                                if($('#isupload'+val).val() == 1)
                                {
                                               $('#check'+val).attr('checked',true);
                                               $('#check'+val).attr('disabled',false);
                                               $('#filechecked'+val).val(1);
                                               $('#assign_to').attr('required',true);
                                }
                    $('#name_file_two'+val).html($('#finallinktwo'+val).val());
                    var ext=$('#finallinktwo'+val).val().split('.').pop().toLowerCase();
                        if($.inArray(ext,['dwg'])==0 || $.inArray(ext,['odg'])==0 || $.inArray(ext,['scm'])==0  || $.inArray(ext,['sch'])==0){
                            return true;
                        }else{
                        alert('Only DWG,ODG,SCM files should upload');
                        }
                                            }
                    function enablethree(val){ //var val=val+1; 
                    var color=document.getElementById('finalkthree'+val);
                    color.style.backgroundColor='lightgreen';
                    if($('#isupload'+val).val() == 1)
                                               {
                                               $('#check'+val).attr('checked',true);
                                               $('#check'+val).attr('disabled',false);
                                               $('#filechecked'+val).val(1); 
                                               }
                    $('#name_file_three'+val).html($('#finallinkthree'+val).val());
                    }
                </script>
                <td>" . $list->release_no . "</td>
                <!--<td>" . $list->release_no . "</td>
                <td><input type='checkbox' id='tot" . $i . "' name='tot[]' " . $totstatus . " " . $totdis . " " . $totdis1 . " " . $totemp . "  /><input type='hidden'  id='totchecked" . $i . "' name='totchecked[]' value='0' /></td>-->
                <script>
                $(document).ready(function(){ 
                        $('#tot'+" . $i . ").change(function()
                        {
                        
                        $('#hidediv').hide();
                        $('#assign_to').empty().append($('<option></option>').val(903916).html('Srikanth Palnati'));
                        
                        if($(this).is(':checked')){ $('#totchecked'+" . $i . ").val(1); }
                        else{ $('#totchecked'+" . $i . ").val(0); }
                        });                       
                });
                </script>
                </tr>";

                $i++;
            } //end of foreach loop

            $getcode = $this->employeedetails->getDeptCode($this->session->userdata("user_id"));
            //        if($this->session->userdata("user_id")!=''){
            if ($getcode == '1206' || $getcode == '1111' || $getcode == '1326' || $getcode == '1213' || $getcode == '1207' || $getcode == '1224' || $getcode == '1205' || $getcode == '1238' || $getcode == '1208' || $getcode == '1221' || $getcode == '1225' || $getcode == '1104' || $getcode == '1324' || $getcode == '1212' || $getcode == '1220' || $getcode == '1211' || $getcode == '1307' || $getcode == '1318' || $getcode == '1319' || $getcode == '1320') {
                $this->load->view('inbox/approvelrelease', $nav_tools);
            } else {
                $this->load->view('error');
            }
        } //end of HOD cond

        if ($ass_role == "HEAD" || $ass_role == "MD" || $ass_role == "DR" || $ass_role == "CHAI") {

            $nav_tools['field'] = "approverstatus"; //hidden field in view 
            $createrstatus = "checkerstatus";  //cond passing in quert db
            $checkerstatus = "approverstatus"; //cond passing in quert db

            //getting emp's under HEAD
            $listofemployes = $this->drawing_master->getemps($this->session->userdata("user_id"));
            $varemps = array();
            foreach ($listofemployes as $emps) {
                array_push($varemps, $emps->empcode);
            }
            $mgr = join(',', $varemps);


            $getAdminList = $this->drawing_master->getalldata($mgr, $createrstatus, $checkerstatus); //to get all records under HEAD  from db
            $i = 1;
            foreach ($getAdminList as $list) {
                //hideing formrights to checkboxs
                if ($list->createrstatus == 1) {
                    $createrstatus = "checked";
                    $createrdis = "";
                    $checkerdis1 = "disabled";
                    $hidden = "";
                } else {
                    $createrstatus = "unchecked";
                    $createrdis = "disabled";
                    $checkerdis1 = "";
                    $hidden = "hidden";
                }
                if ($list->checkerstatus == 1) {
                    $checkerstatus = "checked";
                    $checkdis = "";
                } else {
                    $checkerstatus = "unchecked";
                    $checkdis = "disabled";
                }
                if ($list->approverstatus == 1) {
                    $approverstatus = "checked";
                    $disable = "disabled";
                } else {
                    $approverstatus = "unchecked";
                    $disable = "";
                }
                if ($list->release_no == "R0") {
                    $revno = "00";
                } else {
                    $revno = $list->release_no;
                }
                $dn1 = $list->drawingid . " " . substr($list->projectname, 1, 1) . substr($list->projectname, 3, strlen($list->projectname)) . " " . $list->sizetype . " " . "rev" . $revno;
                $field3 = "NA";
                if (!empty($list->finallinkthree)) {
                    $field3 = "<a title='$dn1' " . $hidden . " href='" . base_url() . "/index.php/drawing/downloaddd/" . $list->drawingid . "'>" . $dn1 . "</a>";
                }

                $nav_tools['tr'] .= "<tr>
                <td>" . $list->unit_no . "&nbsp;&nbsp;&nbsp;&nbsp;<a  href='" . base_url() . "/index.php/drawing/drawingedit/" . $list->drawingid . "/" . $ass_role . "'></a></td>
                <td>
                <a class='fancybox fancybox.ajax' href='" . base_url() . "/index.php/drawing/history/" . $list->drawingid . "'>" . substr($list->drawingname, 0, 40) . "</a></td> 
                <td>" . $list->projectname . "</td>        
                <td>" . $list->size . "</td>
                <td>" . $list->stdpart . "</td>
                <td>" . $list->final . "</td>
                <td>" . $list->sapfinal . "</td>
                <!--<td><input type='checkbox'  id='check' name='check[]' disabled " . $createrstatus . "   /></td>
                <td><input type='checkbox' id='checker' name='checker' disabled " . $checkerstatus . "   /></td>-->               
                <td><input type='hidden' id='drawingid' name='drawingid[]' value='" . $list->drawingid . "' /><input type='hidden' id='empcode' name='empcode[]' value='" . $list->empcode . "' /><input type='hidden' id='version_no' name='version_no[]' value='" . $list->version_no . "' /><input type='hidden' id='release_no' name='release_no[]' value='" . $list->release_no . "' /><input type='hidden'  id='ischecked" . $i . "' name='ischecked[]' value='0' /><input type='checkbox' id='finalapprover" . $i . "' name='finalapprover" . $i . "' " . $approverstatus . " " . $disable . " " . $createrdis . " " . $checkdis . "  /></td>
                <td><input type='text'  id='comment" . $i . "' name='comment[]'   /></td>                
                <script>
                    $(document).ready(function(){ 
                    $('#finalapprover'+" . $i . ").change(function()
                        {
                     if($(this).is(':checked')){ $('#ischecked'+" . $i . ").val(1); }
                     else{ $('#ischecked'+" . $i . ").val(0); } 
                        });
                    });
                </script> 
                <td><a title='$dn1' " . $hidden . " href='" . base_url() . "/index.php/drawing/downloadfile/" . $list->drawingid . "'>" . $dn1 . "</a></td>
                <td><a title='$dn1' " . $hidden . " href='" . base_url() . "/index.php/drawing/downloaddwg/" . $list->drawingid . "'>" . $dn1 . "</a></td>
                <td>" . $field3 . "</td>
                <td>" . $list->release_no . "</td>
                <!--<td>" . $list->release_no . "</td>-->
                </tr>";

                $i++;
            } //end of foreach loop

            $getcode = $this->employeedetails->getDeptCode($this->session->userdata("user_id"));
            if ($getcode == '1206' || $getcode == '1111' || $getcode == '1326' || $getcode == '1213' || $getcode == '1207' || $getcode == '1224' || $getcode == '1205' || $getcode == '1238' || $getcode == '1208' || $getcode == '1221' || $getcode == '1225' || $getcode == '1104' || $getcode == '1324' || $getcode == '1212' || $getcode == '1220' || $getcode == '1211' || $getcode == '1307' || $getcode == '1306' || $getcode == '1318' || $getcode == '1319' || $getcode == '1320' || $ass_role == 'MD' || $ass_role == 'DR' || $ass_role == 'CHAI') {
                $this->load->view('inbox/headapprovel', $nav_tools);
            } else {
                $this->load->view('error');
            }
        } //end of HEAD cond
        $this->load->view('footer');

    } //********** END OF FUNCTION**************
    function drawingupload()
    {   //exit();
        $user_id = $this->session->userdata("user_id");
        $assign_to = $this->input->post("assign_to");
        //get values from view -- post values

        $check = $this->input->post('check');
        $drawingid = $this->input->post('drawingid');
        $empcode = $this->input->post('empcode');
        $comment = $this->input->post('comment');
        $version_array = $this->input->post('version_no');
        $release_array = $this->input->post('release_no');
        $filechecked = $this->input->post('filechecked');

        //initiating arrays

        $tmempcode = array();
        $tmdrawingid = array();
        $glempcode = array();
        $gldrawingid = array();
        $hodempcode = array();
        $hoddrawingid = array();

        //path to pdf and dwg

        $pdfpath = getcwd() . '/application/views/attachments/DRAWING/PDF';
        $dwgpath = getcwd() . '/application/views/attachments/DRAWING/DWG';
        $ddpath = getcwd() . '/application/views/attachments/DRAWING/DD';

        for ($i = 1; $i <= count($drawingid); $i++) {
            $cmt = '';

            //$maillist=$this->drawing_master->getmaillist($drawingid[($i-1)]);
            //foreach($maillist AS $maildetail)

            //to get file name from view
            $field_name = "finallinkone" . $i;
            $field_name_two = "finallinktwo" . $i;
            $field_name_three = "finallinkthree" . $i;

            $version_no = $version_array[$i - 1];
            $release_no = $release_array[$i - 1];

            $list_select = $this->drawing_master->getmaillist($drawingid[($i - 1)]);
            foreach ($list_select as $vvalues)

                if ((@$_FILES['finallinkone' . $i]['name'] != '' || @$_FILES['finallinktwo' . $i]['name'] != '' || @$_FILES['finallinkthree' . $i]['name'] != '') && ($filechecked[$i - 1] == 1)) {
                    if (@$_FILES['finallinkone' . $i]['name'] != '') {

                        //delete code for first file    

                        $del_file = $vvalues->finallinkone;

                        //deleting file
                        if (!empty($del_file)) {
                            unlink($pdfpath . '/' . $del_file);
                        }

                        //first file  upload code  

                        $config['upload_path'] = $pdfpath;
                        $config['allowed_types'] = 'pdf|PDF';
                        $config['encrypt_name'] = TRUE;
                        $config['remove_spaces'] = FALSE;
                        $this->load->library('upload', $config);
                        $this->upload->initialize($config);
                        $this->upload->do_upload($field_name);
                        $file_data = $this->upload->data();
                        $arr_drawingid = array('drawingid' => $drawingid[($i - 1)]);
                        $file_data = array_merge($file_data, $arr_drawingid);
                        $finallinkone = $file_data['file_name'];
                        //$update_array=array('finallinkone'=>$finallinkone,'createrstatus'=>1,'2'=>$drawingid[$i-1]);
                        //print_r($update_array);
                        //$mgr=$this->employeedetails->getMgrId($assign_to);
                        $role = $this->employeedetails->getAssRole($assign_to);
                        // 900507 900502 900486 900312
                        //logic for user  based on user role
                        if (($role == "HOD" || $role == "HEAD" || $role == "MD" || $role == "DR" || $role == "CHAI") || ($assign_to == '900014' && $this->session->userdata("user_id") != '900014') || ($assign_to == '902553' && $this->session->userdata("user_id") != '902553') || ($assign_to == '900472' && $this->session->userdata("user_id") != '900472') || ($assign_to == '900312' && $this->session->userdata("user_id") != '900312') || ($assign_to == '900486' && $this->session->userdata("user_id") != '900486') || ($assign_to == '900502' && $this->session->userdata("user_id") != '900502') || ($assign_to == '900507' && $this->session->userdata("user_id") != '900507')) {
                            $update_array = array('finallinkone' => $finallinkone, 'createrstatus' => '1', 'approvercode' => $assign_to, 'checkerstatus' => '1', 'uploadeduser' => 1, 'comment' => $comment[$i - 1]);
                            //$to1=$this->employeedetails->getMailId($mgr);
                        }

                        /*elseif($role=="TL"){ 
                        $reporting_empcode=$this->employeedetails->getMgrId($mgr);
                        $role=$this->employeedetails->getAssRole($reporting_empcode);
                            if($role=="HOD" || $role=="HEAD" || $role=="MD" || $role=="DR" || $role=="CHAI")
                            {
                            //$to1=$this->employeedetails->getMailId($reporting_empcode);
                            $update_array=array('finallinkone'=>$finallinkone,'createrstatus'=>'1','sendto'=>$mgr,'checkerstatus'=>'1','uploadeduser'=>1,'comment'=>$comment[$i-1]);
                            }
                            else
                            {
                            $update_array=array('finallinkone'=>$finallinkone,'createrstatus'=>'1','sendto'=>$mgr,'uploadeduser'=>1,'comment'=>$comment[$i-1]);
                            //print_r($update_array);            
                            //$to1=$this->employeedetails->getMailId($reporting_empcode);
                            }
                        }*/ else {
                            $update_array = array('finallinkone' => $finallinkone, 'checkercode' => $assign_to, 'createrstatus' => '1', 'uploadeduser' => 1, 'comment' => $comment[$i - 1]);
                            //$to1=$this->employeedetails->getMailId($mgr);
                        }

                        //update query
                        $update = $this->drawing_master->updateseries($update_array, $drawingid[$i - 1]);

                    } //close for first file upload


                    if (@$_FILES['finallinktwo' . $i]['name'] != '') {

                        //second file  upload code

                        $del_file2 = $vvalues->finallinktwo;

                        //deleting file
                        if (!empty($del_file2)) {
                            unlink($dwgpath . '/' . $del_file2);
                        }


                        //$field_name_two=time().$field_name_two;
                        //echo $field_name_two;
                        $config1['upload_path'] = $dwgpath;
                        $config1['allowed_types'] = '*';
                        $config1['encrypt_name'] = TRUE;
                        $config1['remove_spaces'] = FALSE;
                        $this->load->library('upload', $config1);
                        $this->upload->initialize($config1);
                        $this->upload->do_upload($field_name_two);
                        $file_data_two = $this->upload->data();
                        $arr_drawingid = array('drawingid' => $drawingid[$i - 1]);
                        $file_data_two = array_merge($file_data_two, $arr_drawingid);
                        $finallinktwo = $file_data_two['file_name'];
                        //$update_array=array('finallinktwo'=>$finallinktwo,'createrstatus'=>1,'2'=>$drawingid[$i-1]);
                        //print_r($update_array);
                        //$update_array=array('finallinktwo'=>$finallinktwo,'createrstatus'=>'1'); //same logic for 2nd time & 2nd file upload also
                        //$mgr=$this->employeedetails->getMgrId($this->session->userdata("user_id"));
                        $role = $this->employeedetails->getAssRole($assign_to);

                        //logic for user  based on user role
                        if (($role == "HOD" || $role == "HEAD" || $role == "MD" || $role == "DR" || $role == "CHAI") || ($assign_to == '900014' && $this->session->userdata("user_id") != '900014') || ($assign_to == '902553' && $this->session->userdata("user_id") != '902553') || ($assign_to == '900472' && $this->session->userdata("user_id") != '900472') || ($assign_to == '900507' && $this->session->userdata("user_id") != '900507') || ($assign_to == '900502' && $this->session->userdata("user_id") != '900502') || ($assign_to == '900486' && $this->session->userdata("user_id") != '900486') || ($assign_to == '900312' && $this->session->userdata("user_id") != '900312')) {
                            //$to1=$this->employeedetails->getMailId($mgr).'<br />';
                            $update_array = array('finallinktwo' => $finallinktwo, 'approvercode' => $assign_to, 'createrstatus' => '1', 'checkerstatus' => '1', 'uploadeduser' => 1, 'comment' => $comment[$i - 1]);
                        }

                        /*elseif($reporting_role=="TL"){ 
                                $reporting_empcode=$this->employeedetails->getMgrId($mgr);
                                $role=$this->employeedetails->getAssRole($reporting_empcode);
                            if($role=="HOD" || $role=="HEAD" || $role=="MD" || $role=="DR" || $role=="CHAI")
                            {
                            //$to1=$this->employeedetails->getMailId($reporting_empcode);
                            $update_array=array('finallinktwo'=>$finallinktwo,'createrstatus'=>'1','sendto'=>$mgr,'checkerstatus'=>'1','uploadeduser'=>1,'comment'=>$comment[$i-1]);
                            }
                            else
                            {
                            $update_array=array('finallinktwo'=>$finallinktwo,'createrstatus'=>'1','sendto'=>$mgr,'uploadeduser'=>1,'comment'=>$comment[$i-1]);
                                    //$to1=$this->employeedetails->getMailId($reporting_empcode);
                            }
                        }*/ else {
                            $update_array = array('finallinktwo' => $finallinktwo, 'checkercode' => $assign_to, 'createrstatus' => '1', 'uploadeduser' => 1, 'comment' => $comment[$i - 1]);
                            //$to1=$this->employeedetails->getMailId($mgr);
                        }

                        //update query
                        $update = $this->drawing_master->updateseries($update_array, $drawingid[$i - 1]);

                    } //close for first file upload
                    if (@$_FILES['finallinkthree' . $i]['name'] != '') {

                        //second file  upload code

                        $del_file3 = $vvalues->finallinkthree;

                        //deleting file
                        if (!empty($del_file3)) {
                            unlink($ddpath . '/' . $del_file3);
                        }

                        $config2['upload_path'] = $ddpath;
                        $config2['allowed_types'] = '*';
                        $config2['encrypt_name'] = TRUE;
                        $config2['remove_spaces'] = FALSE;
                        $this->load->library('upload', $config2);
                        $this->upload->initialize($config2);
                        $this->upload->do_upload($field_name_three);
                        $file_data_three = $this->upload->data();
                        $arr_drawingid = array('drawingid' => $drawingid[$i - 1]);
                        $file_data_three = array_merge($file_data_three, $arr_drawingid);
                        $finallinkthree = $file_data_three['file_name'];
                        $role = $this->employeedetails->getAssRole($assign_to);

                        //logic for user  based on user role
                        if (($role == "HOD" || $role == "HEAD" || $role == "MD" || $role == "DR" || $role == "CHAI") || ($assign_to == '900014' && $this->session->userdata("user_id") != '900014') || ($assign_to == '902553' && $this->session->userdata("user_id") != '902553') || ($assign_to == '900472' && $this->session->userdata("user_id") != '900472') || ($assign_to == '900312' && $this->session->userdata("user_id") != '900312') || ($assign_to == '900486' && $this->session->userdata("user_id") != '900486') || ($assign_to == '900502' && $this->session->userdata("user_id") != '900502') || ($assign_to == '900507' && $this->session->userdata("user_id") != '900507')) {
                            //$to1=$this->employeedetails->getMailId($mgr).'<br />';
                            $update_array = array('finallinkthree' => $finallinkthree, 'approvercode' => $assign_to, 'createrstatus' => '1', 'checkerstatus' => '1', 'uploadeduser' => 1, 'comment' => $comment[$i - 1]);
                        } else {
                            $update_array = array('finallinkthree' => $finallinkthree, 'checkercode' => $assign_to, 'createrstatus' => '1', 'uploadeduser' => 1, 'comment' => $comment[$i - 1]);
                            //$to1=$this->employeedetails->getMailId($mgr);
                        }

                        //update query
                        $update = $this->drawing_master->updateseries($update_array, $drawingid[$i - 1]);

                    }
                    //insert code to db for comment lines
                    $filechecked = $this->input->post('filechecked'); //if TM/TL/GL/HOD click on checkbox initiater  to upload files
                    if ($filechecked[$i - 1] == 1) {
                        $insert = $drawingid[$i - 1]; //primary key id
                        $comments = array('drawingid' => $insert, 'dwg_received' => '3', 'creater' => '1', 'checker' => 'N', 'approver' => 'N', 'version_no' => $version_no, 'release_no' => $release_no, 'comment' => $comment[$i - 1], 'empcode' => $this->session->userdata("user_id"));
                        $update = $this->drawing_master->insertcomment($comments);
                        //$comment=$this->drawing_master->gethistory($update);
                    }
                    //to send mail -- storing drawingid and empcode in decleared array at starting 
                    array_push($tmdrawingid, $drawingid[$i - 1]);
                    array_push($tmempcode, $empcode[$i - 1]);

                } //end of if cond for both first file and second file of uploads

            //$comment=$this->input->post('comment');


            //Gl approvel code 

            $glchecked = $this->input->post('glchecked'); //if GL click on checkbox reviewer
            if ($glchecked[$i - 1] == 1) {
                $insert = $drawingid[$i - 1]; //primary key id

                //insert code to db for comment lines
                $comments = array('drawingid' => $insert, 'dwg_received' => '3', 'creater' => 'N', 'checker' => '1', 'approver' => 'N', 'version_no' => $version_no, 'release_no' => $release_no, 'comment' => $comment[$i - 1], 'empcode' => $this->session->userdata("user_id"));
                $update = $this->drawing_master->insertcomment($comments);

                //update query
                $update_array = array('checkerstatus' => '1', 'approvercode' => $assign_to, 'comment' => $comment[$i - 1]);     // print_r($update_array);
                $update = $this->drawing_master->updateseries($update_array, $insert);

                //to send mail -- storing drawingid and empcode in decleared array at starting
                array_push($gldrawingid, $drawingid[$i - 1]);
                array_push($glempcode, $empcode[$i - 1]);

            } //end of GL click on checkbox      

            //$comment=$this->input->post('comment');

            //Hod  approvel code    
            $hodchecked = $this->input->post('hodchecked');//if HOD click on checkbox approver
            if ($hodchecked[$i - 1] == 1) {

                $insert = $drawingid[$i - 1]; //primary key id

                //insert code to db for comment lines
                $comments = array('drawingid' => $insert, 'dwg_received' => '3', 'creater' => 'N', 'checker' => 'N', 'approver' => '1', 'version_no' => $version_no, 'release_no' => $release_no, 'comment' => $comment[$i - 1], 'empcode' => $this->session->userdata("user_id"));
                $update = $this->drawing_master->insertcomment($comments);

                //update query
                $update_array = array('approverstatus' => '1', 'me_list' => '1', 'comment' => $comment[$i - 1]);
                $update = $this->drawing_master->updateseries($update_array, $insert);
                // 18-07-2019
                $drawingidli = $this->drawing_master->getmaillist(@$insert);
                foreach ($drawingidli as $drawingidlilu)
                    ;
                if ($drawingidlilu->category == 375 || $drawingidlilu->category == 374 || $drawingidlilu->category == 373) {
                    $array_tot = array(
                        'drawingid' => @$insert,
                        'release_no' => @$release_no,
                    );
                    $this->drawing_master->insertTOT($array_tot);

                    $update_array = array('me_list' => '0');
                    $update = $this->drawing_master->updateseries($update_array, @$insert);
                }

                //to send mail -- storing drawingid and empcode in decleared array at starting
                array_push($hoddrawingid, $drawingid[$i - 1]);
                array_push($hodempcode, $empcode[$i - 1]);

            } //end of HOD click on checkbox 


            //Tot release code to all users
            $totchecked = $this->input->post('totchecked'); //if user click on checkbox for TOT release
            if ($totchecked[$i - 1] == 1) {
                $insert = $drawingid[$i - 1];    //primary key id 
                //update query
                $update_array = array('totstatus' => '1');
                $update = $this->drawing_master->updateseries($update_array, $insert);
            } //end of user click on checkbox


        } //****** END OF FOR LOOP *******


        // tm/tl mail code
        if (count($tmempcode) > 0) {
            $tmarremp = array_values(array_unique($tmempcode)); //will delete duplicate/repeated empcodes

            //loop for all empcode to send mail one by one
            for ($k = 0; $k < count($tmarremp); $k++) {
                $key = array();
                $arraymain = array_combine($tmdrawingid, $tmempcode); //combining empcodes and drawingid's

                //while loop check in empcode in array--($arraymain)

                while ($uniquearr = current($arraymain)) {
                    if ($uniquearr == $tmarremp[$k]) {
                        array_push($key, key($arraymain)); // pushing drawingid -- storing in one array variable 
                    }
                    next($arraymain);
                }
                $keyvalues = join(',', $key);  //joining one or more ids with ',' separation like (1,2,5,10)

                //Mail sending


                $from = $this->employeedetails->getMailId($this->session->userdata("user_id"));
                $to = $this->employeedetails->getMailId($this->input->post('assign_to'));
                //$from="srikanth_p@medha.com";   
                //$to="srikanth_p@medha.com";
                $subject = '';
                $subject = 'Drawings / Schematic For Approval';
                $bcc = '';
                $cc = $from;
                $body = '';
                $body .= '<html><body style="background-color: #F8F8FF; ">';
                $body .= '<i>Dear Sir/Madam,</i><br /></br>';
                $body .= 'Please review and release the drawing in MPLM module';
                $body .= '<br /><br /><table border="1" cellpadding="0" cellspacing="0">
                <tr style="background-color: #e3e3e3;">
                <td align="center"><b>Index</b></td>
                <td align="center"><b>Emp Name</b></td>
                <td align="center"><b>DWG No</b></td>
                <td align="center"><b>SAP No</b></td>
                <td align="center"><b>Drawing Name</b></td>
                <td align="center"><b>Project Name</b></td>             
                <td align="center"><b>Size</b></td>
                <td align="center"><b>Std Part</b></td>
                <td align="center"><b>Comments</b></td>
                </tr>';


                $getinlist = $this->drawing_master->getgrouplist($keyvalues);  //getting all values from db

                //display multiple records from db
                foreach ($getinlist as $maildetail) {
                    $cmt = $maildetail->comment;
                    if ($cmt != '') {
                        $cmt = $maildetail->comment;
                    } else {
                        $cmt = 'No comment';
                    }
                    $body .= '<tr style="">
                <td align="center">' . $maildetail->unit_no . '</td>
                <td align="center">' . $this->employeedetails->getName($maildetail->empcode) . '</td>
                <td align="center">' . $maildetail->final . '</td>
                <td align="center">' . $maildetail->sapfinal . '</td>
                <td align="center">' . $maildetail->drawingname . '</td>
                <td align="center">' . $maildetail->projectname . '</td>
                <td align="center">' . $maildetail->size . '</td>
                <td align="center">' . $maildetail->stdpart . '</td>
                <td align="center">' . $cmt . '</td>
        </tr>';
                }  //end of foreach loop
                $body .= '</table>';
                $body .= '</br>Please review and release the drawing in MPLM module.';
                $body .= '<br><br>Thanks & Regards,<br>';
                $body .= '<em>' . $this->employeedetails->getName($user_id) . '</em>';
                $body .= '</body></html>';
                $mailArray = array('from' => $from, 'to' => $to, 'cc' => $cc, 'bcc' => $bcc, 'subject' => $subject, 'body' => $body);
                $this->utilities->sendingmail($mailArray);
                unset($to, $cc, $bcc, $subject, $body);

            } // end of for loop 
        } // end of if cond for tm/tl mail code


        // gl mail code

        if (count($glempcode) > 0) {
            $glarremp = array_values(array_unique($glempcode));  //will delete duplicate/repeated empcodes

            //loop for all empcode to send mail one by one 
            for ($k = 0; $k < count($glarremp); $k++) {
                $key = array();
                $arraymain = array_combine($gldrawingid, $glempcode); //combining empcodes and drawingid's

                //while loop check in empcode in array--($arraymain)
                while ($uniquearr = current($arraymain)) {
                    if ($uniquearr == $glarremp[$k]) {
                        array_push($key, key($arraymain)); // pushing drawingid -- storing in one array variable 
                    }
                    next($arraymain);
                }

                $keyvalues = join(',', $key);  //joining one or more ids with ',' separation like (1,2,5,10)


                //Mail sending
                //$from1=$this->employeedetails->getMailId($this->session->userdata("user_id"));                                         
                //$mgr=$this->employeedetails->getMgrId($this->session->userdata("user_id"));
                //$to1=$this->employeedetails->getMailId($mgr);

                $from = $this->employeedetails->getMailId($this->session->userdata("user_id"));
                $to = $this->employeedetails->getMailId($this->input->post('assign_to'));
                //$from="srikanth_p@medha.com";   
                //$to="srikanth_p@medha.com";
                $subject = '';
                $subject = 'Drawings / Schematic For Approval';
                $bcc = '';
                $cc = $from . ',' . $this->employeedetails->getMailId($glarremp[$k]);
                $body = '';
                $body .= '<html><body style="background-color: #F8F8FF; ">';
                $body .= '<i>Dear Sir/Madam,</i><br /></br>';
                $body .= 'I have reviewed the Drawing. Requesting to Approve the drawing / Schematic through MPLM';
                $body .= '<br /><br /><table border="1" cellpadding="0" cellspacing="0">
                <tr style="background-color: #e3e3e3;">
                <td align="center"><b>Index</b></td>
                <td align="center"><b>Emp Name</b></td>
                <td align="center"><b>DWG No</b></td>
                <td align="center"><b>SAP No</b></td>
                <td align="center"><b>Drawing Name</b></td>
                <td align="center"><b>Project Name</b></td>             
                <td align="center"><b>Size</b></td>
                <td align="center"><b>Std Part</b></td>
                <td align="center"><b>Comments</b></td>
                </tr>';
                $getinlist = $this->drawing_master->getgrouplist($keyvalues);  //getting all values from db

                //display multiple records from db 
                foreach ($getinlist as $maildetail) {
                    $cmt = $maildetail->comment;
                    if ($cmt != '') {
                        $cmt = $maildetail->comment;
                    } else {
                        $cmt = 'No comment';
                    }
                    $body .= '<tr style="">
                <td align="center">' . $maildetail->unit_no . '</td>
                <td align="center">' . $this->employeedetails->getName($maildetail->empcode) . '</td>
                <td align="center">' . $maildetail->final . '</td>
                <td align="center">' . $maildetail->sapfinal . '</td>
                <td align="center">' . $maildetail->drawingname . '</td>
                <td align="center">' . $maildetail->projectname . '</td>
                <td align="center">' . $maildetail->size . '</td>
                <td align="center">' . $maildetail->stdpart . '</td>
                <td align="center">' . $cmt . '</td>
        </tr>';

                } //end of foreach loop

                $body .= '</table>';
                $body .= '</br>Please Approve and release the drawing in MPLM module.';
                $body .= '<br><br>Thanks & Regards,<br>';
                $body .= '<em>' . $this->employeedetails->getName($user_id) . '</em>';
                $body .= '</body></html>';
                $mailArray = array('from' => $from, 'to' => $to, 'cc' => $cc, 'bcc' => $bcc, 'subject' => $subject, 'body' => $body);
                $this->utilities->sendingmail($mailArray);
                unset($to, $cc, $bcc, $subject, $body);

            } //end of for loop
        } // end of if cond for GL mail code 


        //hod mail code


        if (count($hodempcode) > 0) {
            $hodarremp = array_values(array_unique($hodempcode)); //will delete duplicate/repeated empcodes

            for ($k = 0; $k < count($hodarremp); $k++) {
                $key = array();
                $arraymain = array_combine($hoddrawingid, $hodempcode); //combining empcodes and drawingid's

                //while loop check in empcode in array--($arraymain)
                while ($uniquearr = current($arraymain)) {
                    if ($uniquearr == $hodarremp[$k]) {
                        array_push($key, key($arraymain)); // pushing drawingid -- storing in one array variable
                    }
                    next($arraymain);
                }
                $keyvalues = join(',', $key); //joining one or more ids with ',' separation like (1,2,5,10)

                //mail sending


                $from = $this->employeedetails->getMailId($this->session->userdata("user_id"));
                $to = $this->employeedetails->getMailId($hodarremp[$k]);
                //$from="srikanth_p@medha.com";   
                //$to="srikanth_p@medha.com";
                $subject = '';
                $subject = 'Drawings /Schematic For Approval';
                $bcc = '';
                $cc = '';
                $body = '';
                $body .= '<html><body style="background-color: #F8F8FF; ">';
                $body .= '<i>Dear Associate,</i><br /></br>';
                $body .= 'Your Drawing No is approved.';
                $body .= '<br /><br /><table border="1" cellpadding="0" cellspacing="0">
                <tr style="background-color: #e3e3e3;">
                <td align="center"><b>Index</b></td>
                <td align="center"><b>Emp Name</b></td>
                <td align="center"><b>DWG No</b></td>
                <td align="center"><b>SAP No</b></td>
                <td align="center"><b>Drawing Name</b></td>
                <td align="center"><b>Project Name</b></td>             
                <td align="center"><b>Size</b></td>
                <td align="center"><b>Std Part</b></td>
                <td align="center"><b>Comments</b></td>
                </tr>';

                //getting all values from db     
                $getinlist = $this->drawing_master->getgrouplist($keyvalues);

                //display multiple records from db
                foreach ($getinlist as $maildetail) {
                    $cmt = $maildetail->comment;
                    if ($cmt != '') {
                        $cmt = $maildetail->comment;
                    } else {
                        $cmt = 'No comment';
                    }
                    $body .= '<tr style="">
                <td align="center">' . $maildetail->unit_no . '</td>
                <td align="center">' . $this->employeedetails->getName($maildetail->empcode) . '</td>
                <td align="center">' . $maildetail->final . '</td>
                <td align="center">' . $maildetail->sapfinal . '</td>
                <td align="center">' . $maildetail->drawingname . '</td>
                <td align="center">' . $maildetail->projectname . '</td>
                <td align="center">' . $maildetail->size . '</td>
                <td align="center">' . $maildetail->stdpart . '</td>
                <td align="center">' . $cmt . '</td>
        </tr>';
                }//end of foreach loop
                $body .= '</table>';
                $body .= '</br>Please go for TOT Release in MPLM module.';
                $body .= '<br><br>Thanks & Regards,<br>';
                $body .= '<em>' . $this->employeedetails->getName($user_id) . '</em>';
                $body .= '</body></html>';
                $mailArray = array('from' => $from, 'to' => $to, 'cc' => $cc, 'bcc' => $bcc, 'subject' => $subject, 'body' => $body);
                $this->utilities->sendingmail($mailArray);
                unset($to, $cc, $bcc, $subject, $body);


            } //end of for loop
        } // end of if cond for HOD mail code 

        redirect('inbox/drawing/drawingrelease/show');

    }  // ***********   END OF FUNCTION drawingupload*****************

    function checkerrelease()
    {
        $data['title'] = "Checker Release";
        $data['empcode'] = $this->session->userdata("user_id");
        $data['employeedetails'] = $this->employeedetails->getEmployeeName($this->session->userdata("user_id"));
        $data['empDept'] = $this->employeedetails->getDept($this->session->userdata("user_id"));
        $data['navigationmenu'] = $this->navigationmenu->navigationTabs();
        $this->load->view('header', $data);

        $titleData['title'] = "Checker Release";
        $this->load->view('title', $titleData);

        $nav_tools['tr'] = "";
        $nav_tools['empcode'] = $this->session->userdata("user_id");//storage
        $nav_tools['empname'] = $this->employeedetails->getName($this->session->userdata("user_id"));
        $nav_tools['empdept'] = $this->employeedetails->getDept($this->session->userdata("user_id"));
        if ($this->uri->segment(3) == 'show') {
            $empcode = $this->input->post('empcode');
            $getAdminList = $this->drawing_master->getDetails($empcode);
            $i = 1;
            foreach ($getAdminList as $list) {

                // $getFields_qry=$this->kanban_mat_model->getCardMasterDetails($list->card_num);
                //foreach($getFields_qry as $getFields);
                if ($list->createrstatus == 1) {
                    $createrstatus = "checked";
                    $checkerdis = "";
                } else {
                    $createrstatus = "unchecked";
                    $checkerdis = "disabled";
                }
                if ($list->checkerstatus == 1) {
                    $checkerstatus = "checked";
                    $disable = "disabled";
                } else {
                    $checkerstatus = "unchecked";
                    $disable = "";
                }
                if ($list->approverstatus == 1) {
                    $approverstatus = "checked";
                } else {
                    $approverstatus = "unchecked";
                }
                $nav_tools['tr'] .= "<tr>
                <td>" . $list->drawingname . "</td> 
                <td>" . $list->projectname . "</td>        
                <td>" . $list->size . "</td>
                <td>" . $list->stdpart . "</td>
                <td>" . $list->final . "</td>
                <td>" . $list->sapfinal . "</td>
                <td><input type='hidden' id='drawingid' name='drawingid[]' value='" . $list->drawingid . "' />"
                    . "<input type='checkbox'  id='check' name='check[]' " . $createrstatus . " disabled  /><input type='hidden'  id='ischecked" . $i . "' name='ischecked[]' value='0' /></td>
                <td><input type='checkbox' id='checker" . $i . "' name='checker" . $i . "' " . $checkerstatus . " " . $disable . " " . $checkerdis . "   /></td>
<script>$(document).ready(function(){ $('#checker'+" . $i . ").change(function(){
                     if($(this).is(':checked')){ $('#ischecked'+" . $i . ").val(1); }
                    else{ $('#ischecked'+" . $i . ").val(0); } });});</script>                
<td><input type='checkbox' id='approver' name='approver[]' " . $approverstatus . " disabled   /></td>
                <td><a href='" . base_url() . "/index.php/drawing/downloadfile/" . $list->drawingid . "'>View PDF</a></td>
                <td><a href='" . base_url() . "/index.php/drawing/downloaddwg/" . $list->drawingid . "'>View DWG</a></td>
                <td>" . 'V0' . "</td>
                </tr>";

                $i++;
            }
        }
        $auth = $this->utilities->authrization('kanban', $this->session->userdata("user_id"));
        if ($auth >= 0 || $this->session->userdata("user_id") == "903916" || $this->session->userdata("user_id") == "903916") {
            $this->load->view('checkerrelease', $nav_tools);
        } else {
            $this->load->view('error');
        }
        $this->load->view('footer');
    }
    function downloadfile()
    {
        $file = $this->uri->segment(3);
        $field = "finallinkone";
        $getFile = $this->drawing_master->getFileContent($file, $field);
        $this->load->helper('file');
        $path = file_get_contents(getcwd() . '/application/views/attachments/DRAWING/PDF/' . $getFile);
        //force_download($getFile,$path);
        $g_Filename = $this->drawing_master->getmaillist($file);
        foreach ($g_Filename as $list)
            ;
        if ($list->release_no == "R0") {
            $revno = "00";
        } else {
            $revno = $list->release_no;
        }
        $dn1 = $list->drawingid . " " . substr($list->projectname, 1, 1) . substr($list->projectname, 3, strlen($list->projectname)) . " " . $list->sizetype . " " . "rev" . $revno;
        force_download($dn1 . "." . substr($getFile, -3), $path);
    }

    function downloaddwg()
    {
        //exec('ping -c 3 192.168.140.85',$output,$status);
        //echo $output;
        // print_r($output);
        //exec('scp root@192.168.140.85:/home/sapmos/* /opt/lampp/htdocs/rewamp/DWG ');
//        if($status==0){
//            echo "Success";
//        }

        $file = $this->uri->segment(3);
        $field = "finallinktwo";
        $getFile = $this->drawing_master->getFileContent($file, $field);
        $this->load->helper('file');
        $path = file_get_contents(getcwd() . '/application/views/attachments/DRAWING/DWG/' . $getFile);
        force_download($getFile, $path);
        //$this->load->helper('download');
        //$path=file_get_contents("http://192.168.140.12/srikant/902194.jpg");
        //$path=file_get_contents("http://192.168.140.9/hodata/DATABASE/EDP/SAP/WORKING/Srikanth_Palnati/Technical_Doc/file_delete.png");
        //$getFile="902194.jpg";
        //force_download($getFile,$path);
    }
    function downloaddd()
    {
        $file = $this->uri->segment(3);
        $field = "finallinkthree";
        $getFile = $this->drawing_master->getFileContent($file, $field);
        $this->load->helper('file');
        $path = file_get_contents(getcwd() . '/application/views/attachments/DRAWING/DD/' . $getFile);
        force_download($getFile, $path);
    }
    function downloadfile1()
    {
        $file = $this->uri->segment(3);
        $getFile = $this->drawing_master->getFileContent($file);
        /*  $this->load->helper('download');
          $path=file_get_contents(getcwd().'/application/views/attachments/workshop/USER/'.$getFile);
          force_download($getFile,$path);*/
        $this->output->set_content_type('application/jpg');
        $this->output->set_output(file_get_contents(getcwd() . '/application/views/attachments/workshop/USER/' . $getFile));
    }
    function getprojects()
    {
        $values = "<option value=''>--Select--</option>";
        $values1 = $this->drawing_master->projects();
        foreach ($values1 as $i) {
            $values .= "<option value='" . $i->project_no . "'>" . $i->project . "</option>";
        }
        echo $values;
    }
    function listcategory()
    {
        $cat = "<option value=''>--Select--</option>";
        $catnew = $this->drawing_master->category();
        foreach ($catnew as $i) {
            $cat .= "<option value='" . $i->category . "'>" . $i->categoryname . "</option>";
        }
        echo $cat;
    }
    function code()
    {
        $category = $this->uri->segment(3);
        $getFields_qry = $this->drawing_master->categorycode($category);
        foreach ($getFields_qry as $getFields)
            ;
        $code = $getFields->code;
        echo $code;
    }
    function checkerapproval()
    {

        //getting post values 
        $user_id = $this->session->userdata("user_id");
        $drawingid = $this->input->post('drawingid');
        $empcode = $this->input->post('empcode');
        $glchecked = $this->input->post('glchecked');
        $comment = $this->input->post('comment');
        $version_array = $this->input->post('version_no');
        $release_array = $this->input->post('release_no');

        //defining arrays
        $gldrawingid = array();
        $glempcode = array();
        //if user click on reject button
        if ($this->uri->segment(4) == 'reject') {

            for ($i = 0; $i < count($drawingid); $i++) {
                $cmt = '';

                $version_no = $version_array[$i];
                $release_no = $release_array[$i];

                if ($glchecked[$i] == 1) {

                    $insert = $drawingid[$i];
                    //insert code to db for comment lines
                    $comments = array('drawingid' => $insert, 'dwg_received' => '3', 'creater' => 'N', 'checker' => '0', 'approver' => 'N', 'comment' => $comment[$i], 'version_no' => $version_no, 'release_no' => $release_no, 'empcode' => $this->session->userdata("user_id"));
                    $update = $this->drawing_master->insertcomment($comments);
                    //update query
                    $update_array = array('createrstatus' => '0', 'checkercode' => $this->session->userdata("user_id"), 'comment' => $comment[$i]); //print_r($update_array);    
                    $update = $this->drawing_master->updateseries($update_array, $insert);
                    //to send mail -- storing drawingid and empcode in decleared array at starting
                    array_push($gldrawingid, $drawingid[$i]);
                    array_push($glempcode, $empcode[$i]);
                }  //end of if cond
            } //end of for loop



            if (count($glempcode) > 0) {
                $glarremp = array_values(array_unique($glempcode)); //will delete duplicate/repeated empcodes

                //loop for all empcode to send mail one by one    
                for ($k = 0; $k < count($glarremp); $k++) {
                    $key = array();
                    $arraymain = array_combine($gldrawingid, $glempcode); //combining empcodes and drawingid's

                    //while loop check in empcode in array--($arraymain)
                    while ($uniquearr = current($arraymain)) {
                        if ($uniquearr == $glarremp[$k]) {
                            array_push($key, key($arraymain)); // pushing drawingid -- storing in one array variable
                        }
                        next($arraymain);
                    }
                    $keyvalues = join(',', $key);//joining one or more ids with ',' separation like (1,2,5,10)
                    $from = $this->employeedetails->getMailId($this->session->userdata("user_id"));
                    $to = $this->employeedetails->getMailId($glarremp[$k]);
                    //$from="srikanth_p@medha.com";   
                    //$to="srikanth_p@medha.com";
                    $subject = '';
                    $subject = 'Drawings For Approval';
                    $bcc = '';
                    $cc = '';
                    $body = '';
                    $body .= '<html><body style="background-color: #F8F8FF; ">';
                    $body .= '<i>Dear Associate,</i><br /></br>';
                    $body .= 'Need Changes in below Drawing';
                    $body .= '<br /><br /><table border="1" cellpadding="0" cellspacing="0">
                <tr style="background-color: #e3e3e3;">
                <td align="center"><b>Index</b></td>
                <td align="center"><b>Emp Name</b></td>
                <td align="center"><b>DWG No</b></td>
                <td align="center"><b>SAP No</b></td>
                <td align="center"><b>Drawing Name</b></td>
                <td align="center"><b>Project Name</b></td>             
                <td align="center"><b>Size</b></td>
                <td align="center"><b>Std Part</b></td>
                <td align="center"><b>Comments</b></td>
                </tr>';

                    //getting all values from db
                    $getinlist = $this->drawing_master->getgrouplist($keyvalues);

                    //display multiple records from db
                    foreach ($getinlist as $maildetail) {
                        $cmt = $maildetail->comment;
                        if ($cmt != '') {
                            $cmt = $maildetail->comment;
                        } else {
                            $cmt = 'No comment';
                        }
                        $body .= '<tr style="">
                <td align="center">' . $maildetail->unit_no . '</td>
                <td align="center">' . $this->employeedetails->getName($maildetail->empcode) . '</td>
                <td align="center">' . $maildetail->final . '</td>
                <td align="center">' . $maildetail->sapfinal . '</td>
                <td align="center">' . $maildetail->drawingname . '</td>
                <td align="center">' . $maildetail->projectname . '</td>
                <td align="center">' . $maildetail->size . '</td>
                <td align="center">' . $maildetail->stdpart . '</td>
                <td align="center">' . $cmt . '</td>
        </tr>';

                    }//end of foreach loop
                    $body .= '</table>';
                    $body .= '<br><br>Thanks & Regards,<br>';
                    $body .= '<em>' . $this->employeedetails->getName($user_id) . '</em>';
                    $body .= '</body></html>';
                    $mailArray = array('from' => $from, 'to' => $to, 'cc' => $cc, 'bcc' => $bcc, 'subject' => $subject, 'body' => $body);
                    $this->utilities->sendingmail($mailArray);
                    unset($to, $cc, $bcc, $subject, $body);


                }  //end of for loop
            } //end of if cond
        } //end of reject cond if

        redirect('inbox/drawing/drawingrelease/show');

    } //**********  END OF FUNCTION  ********

    function approvelrelease()
    {
        $data['title'] = "Approvel Release";
        $data['empcode'] = $this->session->userdata("user_id");
        $data['employeedetails'] = $this->employeedetails->getEmployeeName($this->session->userdata("user_id"));
        $data['empDept'] = $this->employeedetails->getDept($this->session->userdata("user_id"));
        $data['navigationmenu'] = $this->navigationmenu->navigationTabs();
        $this->load->view('header', $data);

        $titleData['title'] = "Approvel Release";
        $this->load->view('title', $titleData);

        $nav_tools['tr'] = "";
        $nav_tools['empcode'] = $this->session->userdata("user_id");//storage
        $nav_tools['empname'] = $this->employeedetails->getName($this->session->userdata("user_id"));
        $nav_tools['empdept'] = $this->employeedetails->getDept($this->session->userdata("user_id"));
        $getAdminList = $this->drawing_master->getDetails("");
        $i = 1;
        foreach ($getAdminList as $list) {

            // $getFields_qry=$this->kanban_mat_model->getCardMasterDetails($list->card_num);
            //foreach($getFields_qry as $getFields);
            if ($list->createrstatus == 1) {
                $createrstatus = "checked";
                $createrdis = "";
            } else {
                $createrstatus = "unchecked";
                $createrdis = "disabled";
            }
            if ($list->checkerstatus == 1) {
                $checkerstatus = "checked";
                $checkdis = "";
            } else {
                $checkerstatus = "unchecked";
                $checkdis = "disabled";
            }
            if ($list->approverstatus == 1) {
                $approverstatus = "checked";
                $disable = "disabled";
            } else {
                $approverstatus = "unchecked";
                $disable = "";
            }
            $nav_tools['tr'] .= "<tr>
                <td>" . $list->drawingname . "</td> 
                <td>" . $list->projectname . "</td>        
                <td>" . $list->size . "</td>
                <td>" . $list->stdpart . "</td>
                <td>" . $list->final . "</td>
                <td>" . $list->sapfinal . "</td>
                <td><input type='hidden' id='drawingid' name='drawingid[]' value='" . $list->drawingid . "' />"
                . "<input type='checkbox'  id='check' name='check[]' " . $createrstatus . "  disabled  /><input type='hidden'  id='ischecked" . $i . "' name='ischecked[]' value='0' /></td>
                <td><input type='checkbox' id='checker' name='checker' disabled " . $checkerstatus . "   /></td>               
                <td><input type='checkbox' id='approver" . $i . "' name='approver" . $i . "' " . $approverstatus . " " . $disable . " " . $createrdis . " " . $checkdis . "  /></td>
                <script>$(document).ready(function(){ $('#approver'+" . $i . ").change(function(){
                     if($(this).is(':checked')){ $('#ischecked'+" . $i . ").val(1); }
                    else{ $('#ischecked'+" . $i . ").val(0); } });});</script> 
                <td><a href='" . base_url() . "/index.php/drawing/downloadfile/" . $list->drawingid . "'>View PDF</a></td>
                <td><a href='" . base_url() . "/index.php/drawing/downloaddwg/" . $list->drawingid . "'>View DWG</a></td>
                <td>" . 'V0' . "</td>
                </tr>";

            $i++;
        }
        $auth = $this->utilities->authrization('kanban', $this->session->userdata("user_id"));
        if ($auth = 0 || $this->session->userdata("user_id") == "903916" || $this->session->userdata("user_id") == "903916") {
            $this->load->view('approvelrelease', $nav_tools);
        } else {
            $this->load->view('error');
        }
        $this->load->view('footer');
    }
    function approval()
    {
        //exit();
        //getting post values 
        $user_id = $this->session->userdata("user_id");
        $drawingid = $this->input->post('drawingid');
        $empcode = $this->input->post('empcode');
        $hodchecked = $this->input->post('hodchecked');
        $comment = $this->input->post('comment');
        $version_array = $this->input->post('version_no');
        $release_array = $this->input->post('release_no');

        //defining arrays
        $hoddrawingid = array();
        $hodempcode = array();
        //getting post values //defining arrays //if user click on reject button//insert code to db for comment lines//to send mail -- storing drawingid and empcode in decleared array at starting

        //if user click on reject button
        if ($this->uri->segment(4) == 'reject') {

            for ($i = 0; $i < count($drawingid); $i++) {
                $cmt = '';
                $version_no = $version_array[$i];
                $release_no = $release_array[$i];

                if ($hodchecked[$i] == 1) {
                    $insert = $drawingid[$i];

                    //insert code to db for comment lines
                    $comments = array('drawingid' => $insert, 'dwg_received' => '3', 'creater' => 'N', 'checker' => 'N', 'approver' => '0', 'comment' => $comment[$i], 'version_no' => $version_no, 'release_no' => $release_no, 'empcode' => $this->session->userdata("user_id"));
                    $update = $this->drawing_master->insertcomment($comments);
                    //updatequery
                    $update_array = array('createrstatus' => '0', 'checkerstatus' => '0', 'approvercode' => $this->session->userdata("user_id"), 'comment' => $comment[$i]);
                    $update = $this->drawing_master->updateseries($update_array, $insert);
                    //to send mail -- storing drawingid and empcode in decleared array at starting
                    array_push($hoddrawingid, $drawingid[$i]);
                    array_push($hodempcode, $empcode[$i]);
                } //end of if cond
            } //end of for loop

            //mail code



            if (count($hodempcode) > 0) {
                $hodarremp = array_values(array_unique($hodempcode)); //will delete duplicate/repeated empcodes

                //loop for all empcode to send mail one by one    
                for ($k = 0; $k < count($hodarremp); $k++) {
                    $key = array();
                    $arraymain = array_combine($hoddrawingid, $hodempcode); //combining empcodes and drawingid's

                    //while loop check in empcode in array--($arraymain)
                    while ($uniquearr = current($arraymain)) {
                        if ($uniquearr == $hodarremp[$k]) {
                            array_push($key, key($arraymain)); // pushing drawingid -- storing in one array variable
                        }
                        next($arraymain);
                    }
                    $keyvalues = join(',', $key);//joining one or more ids with ',' separation like (1,2,5,10)

                    //Mail code

                    $from = $this->employeedetails->getMailId($this->session->userdata("user_id"));
                    $to = $this->employeedetails->getMailId($hodarremp[$k]);
                    //$from="srikanth_p@medha.com";   
                    //$to="srikanth_p@medha.com";
                    $subject = '';
                    $subject = 'Drawings For Approval';
                    $bcc = '';
                    $cc = '';
                    $body = '';
                    $body .= '<html><body style="background-color: #F8F8FF; ">';
                    $body .= '<i>Dear Associate,</i><br /></br>';
                    $body .= 'Need Changes in below Drawing';
                    $body .= '<br /><br /><table border="1" cellpadding="0" cellspacing="0">
                <tr style="background-color: #e3e3e3;">
                <td align="center"><b>Index</b></td>
                <td align="center"><b>Emp Name</b></td>
                <td align="center"><b>DWG No</b></td>
                <td align="center"><b>SAP No</b></td>
                <td align="center"><b>Drawing Name</b></td>
                <td align="center"><b>Project Name</b></td>             
                <td align="center"><b>Size</b></td>
                <td align="center"><b>Std Part</b></td>
                <td align="center"><b>Comments</b></td>
                </tr>';

                    //getting all values from db
                    $getinlist = $this->drawing_master->getgrouplist($keyvalues);

                    //display multiple records from db 
                    foreach ($getinlist as $maildetail) {
                        $cmt = $maildetail->comment;
                        if ($cmt != '') {
                            $cmt = $maildetail->comment;
                        } else {
                            $cmt = 'No comment';
                        }
                        $body .= '<tr style="">
                <td align="center">' . $maildetail->unit_no . '</td>
                <td align="center">' . $this->employeedetails->getName($maildetail->empcode) . '</td>
                <td align="center">' . $maildetail->final . '</td>
                <td align="center">' . $maildetail->sapfinal . '</td>
                <td align="center">' . $maildetail->drawingname . '</td>
                <td align="center">' . $maildetail->projectname . '</td>
                <td align="center">' . $maildetail->size . '</td>
                <td align="center">' . $maildetail->stdpart . '</td>
                <td align="center">' . $cmt . '</td>
        </tr>';

                    }//end of foreach loop
                    $body .= '</table>';
                    $body .= '<br><br>Thanks & Regards,<br>';
                    $body .= '<em>' . $this->employeedetails->getName($user_id) . '</em>';
                    $body .= '</body></html>';
                    $mailArray = array('from' => $from, 'to' => $to, 'cc' => $cc, 'bcc' => $bcc, 'subject' => $subject, 'body' => $body);
                    $this->utilities->sendingmail($mailArray);
                    unset($to, $cc, $bcc, $subject, $body);

                } //end of for loop
            } //end of if cond
        } //end of if cond to reject button
        redirect('inbox/drawing/drawingrelease/show');

    } // *********** END OF FUNCTION ******

    function headapproval()
    {
        $user_id = $this->session->userdata("user_id");
        $drawingid = $this->input->post('drawingid');
        $empcode = $this->input->post('empcode');
        $headdrawingid = array();
        $headempcode = array();
        $ischecked = $this->input->post('ischecked');
        $comment = $this->input->post('comment');
        $version_array = $this->input->post('version_no');
        $release_array = $this->input->post('release_no');
        if ($this->uri->segment(4) == 'release') {
            for ($i = 0; $i < count($drawingid); $i++) {
                $cmt = '';
                $version_no = $version_array[$i];
                $release_no = $release_array[$i];
                if ($ischecked[$i] == 1) {

                    $insert = $drawingid[$i];
                    //insert code to db for comment lines
                    $comments = array('drawingid' => $insert, 'dwg_received' => '3', 'creater' => 'N', 'checker' => 'N', 'approver' => '1', 'comment' => $comment[$i], 'version_no' => $version_no, 'release_no' => $release_no, 'empcode' => $this->session->userdata("user_id"));
                    $update = $this->drawing_master->insertcomment($comments);
                    //update query
                    $update_array = array('approverstatus' => '1', 'me_list' => '1', 'comment' => $comment[$i]);  //print_r($update_array);    
                    $update = $this->drawing_master->updateseries($update_array, $insert);
                    // 18-07-2019

                    $drawingidli = $this->drawing_master->getmaillist(@$insert);
                    foreach ($drawingidli as $drawingidlilu)
                        ;
                    if ($drawingidlilu->category == 375 || $drawingidlilu->category == 374 || $drawingidlilu->category == 373) {
                        $array_tot = array(
                            'drawingid' => @$insert,
                            'release_no' => @$release_no,
                        );
                        $this->drawing_master->insertTOT($array_tot);

                        $update_array = array('me_list' => '0');
                        $update = $this->drawing_master->updateseries($update_array, $insert);
                    }

                    //to send mail -- storing drawingid and empcode in decleared array at starting 
                    array_push($headdrawingid, $drawingid[$i]);
                    array_push($headempcode, $empcode[$i]);
                }
            }
            //mail code

            //mail code to reject by gl
            //getting post values //defining arrays 
            ////if user click on reject button//insert code to db for comment lines
            ////to send mail -- storing drawingid and empcode in decleared array at starting  
            //will delete duplicate/repeated empcodes
            //joining one or more ids with ',' separation like (1,2,5,10)
            ////pushing drawingid -- storing in one array variable 
            // //while loop check in empcode in array--($arraymain)
            // //combining empcodes and drawingid's//will delete duplicate/repeated empcodes
            // //loop for all empcode to send mail one by one                                         
            //getting all values from db//display multiple records from db //end of foreach loop

            if (count($headempcode) > 0) {

                $headarremp = array_values(array_unique($headempcode)); //will delete duplicate/repeated empcodes

                for ($k = 0; $k < count($headarremp); $k++) {
                    $key = array();
                    $arraymain = array_combine($headdrawingid, $headempcode); //combining empcodes and drawingid's
                    while ($uniquearr = current($arraymain)) {
                        if ($uniquearr == $headarremp[$k]) {
                            array_push($key, key($arraymain)); //pushing drawingid -- storing in one array variable 
                        }
                        next($arraymain);
                    }
                    $keyvalues = join(',', $key); //joining one or more ids with ',' separation like (1,2,5,10)

                    //Mail code

                    $from = $this->employeedetails->getMailId($this->session->userdata("user_id"));
                    $to = $this->employeedetails->getMailId($headarremp[$k]);
                    //$from="srikanth_p@medha.com";   
                    //$to="srikanth_p@medha.com";
                    $subject = '';
                    $subject = 'Drawings For Approval';
                    $bcc = '';
                    $cc = '';
                    $body = '';
                    $body .= '<html><body style="background-color: #F8F8FF; ">';
                    $body .= '<i>Dear Associate,</i><br /></br>';
                    $body .= 'Your Drawing No is approved.';
                    $body .= '<br /><br /><table border="1" cellpadding="0" cellspacing="0">
                <tr style="background-color: #e3e3e3;">
                <td align="center"><b>Index</b></td>
                <td align="center"><b>Emp Name</b></td>
                <td align="center"><b>DWG No</b></td>
                <td align="center"><b>SAP No</b></td>
                <td align="center"><b>Drawing Name</b></td>
                <td align="center"><b>Project Name</b></td>             
                <td align="center"><b>Size</b></td>
                <td align="center"><b>Std Part</b></td>
                <td align="center"><b>Comments</b></td>
                </tr>';

                    //getting all values from db   
                    $getinlist = $this->drawing_master->getgrouplist($keyvalues);
                    //display multiple records from db 
                    foreach ($getinlist as $maildetail) {
                        $cmt = $maildetail->comment;
                        if ($cmt != '') {
                            $cmt = $maildetail->comment;
                        } else {
                            $cmt = 'No comment';
                        }
                        $body .= '<tr style="">
                <td align="center">' . $maildetail->unit_no . '</td>
                <td align="center">' . $this->employeedetails->getName($maildetail->empcode) . '</td>
                <td align="center">' . $maildetail->final . '</td>
                <td align="center">' . $maildetail->sapfinal . '</td>
                <td align="center">' . $maildetail->drawingname . '</td>
                <td align="center">' . $maildetail->projectname . '</td>
                <td align="center">' . $maildetail->size . '</td>
                <td align="center">' . $maildetail->stdpart . '</td>
                <td align="center">' . $cmt . '</td>
        </tr>';

                    }//end of foreach loop
                    $body .= '</table>';
                    $body .= '</br>Please go for TOT Release in MPLM module.';
                    $body .= '<br><br>Thanks & Regards,<br>';
                    $body .= '<em>' . $this->employeedetails->getName($user_id) . '</em>';
                    $body .= '</body></html>';
                    $mailArray = array('from' => $from, 'to' => $to, 'cc' => $cc, 'bcc' => $bcc, 'subject' => $subject, 'body' => $body);
                    $this->utilities->sendingmail($mailArray);
                    unset($to, $cc, $bcc, $subject, $body);


                }  //end of for loop
            } //end of if cond
        } //end of release if cond

        if ($this->uri->segment(4) == 'reject') {
            for ($i = 0; $i < count($drawingid); $i++) {
                $cmt = '';
                $version_no = $version_array[$i];
                $release_no = $release_array[$i];
                if ($ischecked[$i] == 1) {
                    $insert = $drawingid[$i];

                    //insert code to db for comment lines
                    $comments = array('drawingid' => $insert, 'dwg_received' => '3', 'creater' => 'N', 'checker' => 'N', 'approver' => '0', 'comment' => $comment[$i], 'version_no' => $version_no, 'release_no' => $release_no, 'empcode' => $this->session->userdata("user_id"));
                    $update = $this->drawing_master->insertcomment($comments);
                    //update query
                    $update_array = array('createrstatus' => '0', 'checkerstatus' => '0', 'comment' => $comment[$i]);   //print_r($update_array); checkercode approvercode
                    $update = $this->drawing_master->updateseries($update_array, $insert);
                    //to send mail -- storing drawingid and empcode in decleared array at starting
                    array_push($headdrawingid, $drawingid[$i]);
                    array_push($headempcode, $empcode[$i]);
                } //end of if cond
            } //end of for loop

            //mail code



            if (count($headempcode) > 0) {

                $headarremp = array_values(array_unique($headempcode)); //will delete duplicate/repeated empcodes
                for ($k = 0; $k < count($headarremp); $k++) {
                    $key = array();
                    $arraymain = array_combine($headdrawingid, $headempcode); //combining empcodes and drawingid's
                    //loop for all empcode to send mail one by one 
                    while ($uniquearr = current($arraymain)) {
                        if ($uniquearr == $headarremp[$k]) {
                            array_push($key, key($arraymain)); //pushing drawingid -- storing in one array variable 
                        }
                        next($arraymain);
                    }
                    $keyvalues = join(',', $key);  //joining one or more ids with ',' separation like (1,2,5,10)

                    //Mail code 


                    $from = $this->employeedetails->getMailId($this->session->userdata("user_id"));
                    $to = $this->employeedetails->getMailId($headarremp[$k]);
                    //$from="srikanth_p@medha.com";   
                    //$to="srikanth_p@medha.com";
                    $subject = '';
                    $subject = 'Drawings For Approval';
                    $bcc = '';
                    $cc = '';
                    $body = '';
                    $body .= '<html><body style="background-color: #F8F8FF; ">';
                    $body .= '<i>Dear Associate,</i><br /></br>';
                    $body .= 'Need Changes in below Drawing No';
                    $body .= '<br /><br /><table border="1" cellpadding="0" cellspacing="0">
               <tr style="background-color: #e3e3e3;">
                <td align="center"><b>Index</b></td>
                <td align="center"><b>Emp Name</b></td>
                <td align="center"><b>DWG No</b></td>
                <td align="center"><b>SAP No</b></td>
                <td align="center"><b>Drawing Name</b></td>
                <td align="center"><b>Project Name</b></td>             
                <td align="center"><b>Size</b></td>
                <td align="center"><b>Std Part</b></td>
                <td align="center"><b>Comments</b></td>
                </tr>';
                    $getinlist = $this->drawing_master->getgrouplist($keyvalues); //getting all values from db
                    //display multiple records from db
                    foreach ($getinlist as $maildetail) {
                        $cmt = $maildetail->comment;
                        if ($cmt != '') {
                            $cmt = $maildetail->comment;
                        } else {
                            $cmt = 'No comment';
                        }
                        $body .= '<tr style="">
                <td align="center">' . $maildetail->unit_no . '</td>
                <td align="center">' . $this->employeedetails->getName($maildetail->empcode) . '</td>
                <td align="center">' . $maildetail->final . '</td>
                <td align="center">' . $maildetail->sapfinal . '</td>
                <td align="center">' . $maildetail->drawingname . '</td>
                <td align="center">' . $maildetail->projectname . '</td>
                <td align="center">' . $maildetail->size . '</td>
                <td align="center">' . $maildetail->stdpart . '</td>
                <td align="center">' . $cmt . '</td>
        </tr>';

                    }//end of foreach loop
                    $body .= '</table>';
                    //$body.='</br>Please review and release the drawing in MPLM module';
                    $body .= '<br><br>Thanks & Regards,<br>';
                    $body .= '<em>' . $this->employeedetails->getName($user_id) . '</em>';
                    $body .= '</body></html>';
                    $mailArray = array('from' => $from, 'to' => $to, 'cc' => $cc, 'bcc' => $bcc, 'subject' => $subject, 'body' => $body);
                    $this->utilities->sendingmail($mailArray);
                    unset($to, $cc, $bcc, $subject, $body);
                } //end of for
            } //end of if
        } //end of if cond reject

        redirect('inbox/drawing/drawingrelease');
    } //********  END OF FUNCTION  ********
    function totapproval()
    {


        //getting post values    
        $drawingid = $this->input->post('drawingid');
        $ischecked = $this->input->post('ischecked');
        $totchecked = $this->input->post('totchecked');


        for ($i = 0; $i < count($drawingid); $i++) {
            if ($ischecked[$i] == 1) {

                $insert = $drawingid[$i];
                //update query
                $update_array = array('totstatus' => '1');
                $update = $this->drawing_master->updateseries($update_array, $insert);
            }
            if ($totchecked[$i] == 1) {

                $insert = $drawingid[$i];
                //update query
                $update_array = array('totstatus' => '1');
                $update = $this->drawing_master->updateseries($update_array, $insert);
            }
        }
        redirect('drawing/drawingrelease');
    } // ********* END OF FUNCTION **********
    function newversion()
    {
        $data['title'] = "New Version";
        $data['empcode'] = $this->session->userdata("user_id");
        $data['employeedetails'] = $this->employeedetails->getEmployeeName($this->session->userdata("user_id"));
        $data['empDept'] = $this->employeedetails->getDept($this->session->userdata("user_id"));
        $data['navigationmenu'] = $this->navigationmenu->navigationTabs();
        $this->load->view('header', $data);
        $nav_tools['tr'] = "";
        $titleData['title'] = "New Version";
        $this->load->view('title', $titleData);

        //POST VALUES FROM VIEW

        $final = $this->input->post('final');
        $sapfinal = $this->input->post('sapfinal');

        //getting values from db
        $getlist = $this->drawing_master->getlist($final, $sapfinal, 0);

        if (count($getlist) > 0) {
            foreach ($getlist as $list)
                if (!empty($list->checkercode)) {
                    $nav_tools['assign_to'] = $list->checkercode;
                } else if (!empty($list->approvercode)) {
                    $nav_tools['assign_to'] = $list->approvercode;
                }
            $nav_tools['tr'] .= "<tr><style>input[type=file]{width :300px;}</style>
                <td>" . $list->unit_no . "</td>
                <td><a class='fancybox fancybox.ajax' href='" . base_url() . "/index.php/drawing/history/" . $list->drawingid . "'>" . $list->drawingname . "</a></td> 
                <td>" . $list->projectname . "</td>        
                <td>" . $list->size . "</td>
                <td>" . $list->stdpart . "</td>
                <td>" . $list->final . "</td>
                <td>" . $list->sapfinal . "</td>
                <td><input type='checkbox' id='check' name='check' disabled=''  /><input type='hidden'  id='drawingid' name='drawingid[]' value='$list->drawingid' /><input type='hidden'  id='ischecked' name='ischecked[]' value='0' /><input type='hidden' id='version_no' name='version_no[]' value='" . $list->version_no . "' /><input type='hidden' id='release_no' name='release_no[]' value='" . $list->release_no . "' /></td>
                <td><input type='text'   id='comment' name='comment[]'   /></td>                
                <td><input type='file' id='finallinkone' hidden='' name='finallinkone' onchange='enableone()'  />
                    <input type='button' id='finalkone'  name='finalone' value='Browse'  onclick='callfileone(this.parentNode.parentNode.rowIndex);'/></td>
                <td><input type='file' id='finallinktwo' hidden='' onchange='enabletwo();' name='finallinktwo'   />
                    <input type='button' id='finalktwo' name='finalktwo' value='Browse'  onclick='callfiletwo(this.parentNode.parentNode.rowIndex);'/></td>
                <script>  
                     function callfileone(val){ //var val=val+1;
                                                 $('#finallinkone').click();       
                                              }
                     function callfiletwo(val){ //var val=val+1;
                                                $('#finallinktwo').click();
                                              }
                     function enableone(){ 
                            var color1=document.getElementById('finalkone'); 
                            color1.style.backgroundColor='lightgreen'; 
                                               $('#check').attr('checked',true);
                                               $('#check').attr('disabled',false);
                                               $('#ischecked').val(1);
                                        }
                     function enabletwo(){ 
                            var color2=document.getElementById('finalktwo');
                            color2.style.backgroundColor='lightgreen';
                                               $('#check').attr('checked',true);
                                               $('#check').attr('disabled',false);
                                               $('#ischecked').val(1);
                                         }
                 </script> 
                <td>" . $list->version_no . "</td>
                <td>" . $list->release_no . "</td>
               <script>
                $(document).ready(function()
                { 
                         $('#check').change(function()
                        {
                        if($(this).is(':checked')){ $('#ischecked').val(1); }
                        else{ $('#ischecked').val(0); } 
                        });                       
                });
                </script>                 
        </tr>";
        } else {
            $nav_tools['assign_to'] = '';
            $nav_tools['tr'] .= "<tr><td colspan=12 style=color:#f00;  >Drawing number is wrong please enter correct Drawing number</td></tr>";
        }

        $getcode = $this->employeedetails->getDeptCode($this->session->userdata("user_id"));
        if ($getcode == '1212' || $getcode == '1220' || $getcode == '1211' || $getcode == '1307' || $getcode == '1318' || $getcode == '1319' || $getcode == '1320') {
            $this->load->view('newversion', $nav_tools);
        } else {
            $this->load->view('error');
        }
        $this->load->view('footer');
    } //*********** END OF FUNCTION  ********
    function versionupload()
    {

        //getting post values
        $user_id = $this->session->userdata("user_id");
        $check = $this->input->post('ischecked');
        $drawingid = $this->input->post('drawingid');
        $comment = $this->input->post('comment');
        $version_value = $this->input->post('version_no');
        $release_value = $this->input->post('release_no');

        if ($check[0] == 1) {

            //getting all values from db    
            $list = $this->drawing_master->getmaillist($drawingid[0]);

            //display multiple records from db
            foreach ($list as $getlist) {
                $arr_values = array(
                    'drawingid' => $getlist->drawingid,
                    'finallinkone' => $getlist->finallinkone,
                    'finallinktwo' => $getlist->finallinktwo,
                    'empcode' => $this->session->userdata("user_id"),
                    'version_no' => $getlist->version_no,
                    'release_no' => $getlist->release_no
                );

                //inserting version/revision to db table to maintain track 
                $insert = $this->drawing_master->insertversionNtry($arr_values);


                //code to  version
                if ($this->uri->segment(3) == 'version') {
                    $var = $getlist->version_no;
                    $version = preg_replace('/[a-zA-Z]/', '', $var);
                    $version_no = "V" . ($version + 1);
                    $revsion_no = $getlist->release_no;
                }//end of if 

                //code to revision
                if ($this->uri->segment(3) == 'revision') {
                    $version_no = $getlist->version_no;
                    $var1 = $getlist->release_no;
                    $revsion = preg_replace('/[a-zA-Z]/', '', $var1);
                    $revsion_no = "R" . ($revsion + 1);
                    $version_no = 'V0';
                }//end of if

            }//end of foreach loop


            //path to pdf and dwg



            $pdfpath = getcwd() . '/application/views/attachments/DRAWING/PDF';
            $dwgpath = getcwd() . '/application/views/attachments/DRAWING/DWG';

            //to get file name from view
            $field_name = "finallinkone";
            $field_name_two = "finallinktwo";

            //first file  upload code
            if (@$_FILES['finallinkone']['name'] != '') {
                $config['upload_path'] = $pdfpath;
                $config['allowed_types'] = 'pdf|PDF';
                $this->load->library('upload', $config);
                $this->upload->initialize($config);
                $this->upload->do_upload($field_name);
                $file_data = $this->upload->data();
                $finallinkone = $file_data['file_name'];

                //logic for user  based on user role 
                $mgr = $this->employeedetails->getMgrId($this->input->post('assign_to'));
                $reporting_role = $this->employeedetails->getAssRole($this->input->post('assign_to')); //exit();
                if (($reporting_role == "HOD" || $reporting_role == "HEAD" || $reporting_role == "MD" || $reporting_role == "DR" || $reporting_role == "CHAI") || ($reporting_role == "GL" && $this->input->post('assign_to') == '901170' && $this->session->userdata("user_id") != '901170')) {
                    $update_array = array('finallinkone' => $finallinkone, 'createrstatus' => '1', 'checkerstatus' => '1', 'approverstatus' => '0', 'comment' => $comment[0], 'version_no' => $version_no, 'release_no' => $revsion_no); //print_r($update_array);
                    //$to=$this->employeedetails->getMailId($mgr);
                }
                /*elseif($reporting_role=="TL")
                { 
                        $reporting_empcode=$this->employeedetails->getMgrId($mgr);
                        $role=$this->employeedetails->getAssRole($reporting_empcode);
                        if($role=="HOD" || $role=="HEAD" || $role=="MD" || $role=="DR" || $role=="CHAI")
                        { 
                        //$to=$this->employeedetails->getMailId($reporting_empcode);
                        $update_array=array('finallinkone'=>$finallinkone,'sendto'=>$mgr,'createrstatus'=>'1','checkerstatus'=>'1','approverstatus'=>'0','comment'=>$comment[0],'version_no'=>$version_no,'release_no'=>$revsion_no);
                        }
                        else
                        {
                            $update_array=array('finallinkone'=>$finallinkone,'createrstatus'=>'1','checkerstatus'=>'0','approverstatus'=>'0','comment'=>$comment[0],'sendto'=>$mgr,'version_no'=>$version_no,'release_no'=>$revsion_no);
                            //$to=$this->employeedetails->getMailId($reporting_empcode);
                        }

                }*/ else {
                    //$to=$this->employeedetails->getMailId($mgr);
                    $update_array = array('finallinkone' => $finallinkone, 'createrstatus' => '1', 'checkerstatus' => '0', 'approverstatus' => '0', 'comment' => $comment[0], 'version_no' => $version_no, 'release_no' => $revsion_no);
                }
                //update query
                $update = $this->drawing_master->updateseries($update_array, $drawingid[0]);

            } //close for first file upload

            //first file  upload code
            if (@$_FILES['finallinktwo']['name'] != '') {

                $config1['upload_path'] = $dwgpath;
                $config1['allowed_types'] = '*';
                $this->load->library('upload', $config1);
                $this->upload->initialize($config1);
                $this->upload->do_upload($field_name_two);
                $file_data_two = $this->upload->data();
                $finallinktwo = $file_data_two['file_name'];


                //logic for user  based on user role         
                //same logic for 2nd time & 2nd file upload also


                $mgr = $this->employeedetails->getMgrId($this->input->post('assign_to'));
                $reporting_role = $this->employeedetails->getAssRole($this->input->post('assign_to'));
                if (($reporting_role == "HOD" || $reporting_role == "HEAD" || $reporting_role == "MD" || $reporting_role == "DR" || $reporting_role == "CHAI") || ($reporting_role == "GL" && $this->input->post('assign_to') == '901170' && $this->session->userdata("user_id") != '901170')) {
                    $update_array = array('finallinktwo' => $finallinktwo, 'createrstatus' => '1', 'checkerstatus' => '1', 'approverstatus' => '0', 'comment' => $comment[0], 'version_no' => $version_no, 'release_no' => $revsion_no); //print_r($update_array);
                    //$to=$this->employeedetails->getMailId($mgr);
                }
                /*elseif($reporting_role=="TL")
                { 
                            $reporting_empcode=$this->employeedetails->getMgrId($mgr);
                            $role=$this->employeedetails->getAssRole($reporting_empcode);
                            if($role=="HOD" || $role=="HEAD" || $role=="MD" || $role=="DR" || $role=="CHAI")
                            {
                                //$to=$this->employeedetails->getMailId($reporting_empcode);
                                $update_array=array('finallinktwo'=>$finallinktwo,'sendto'=>$mgr,'createrstatus'=>'1','checkerstatus'=>'1','comment'=>$comment[0],'approverstatus'=>'0','version_no'=>$version_no,'release_no'=>$revsion_no);
                            }
                            else
                            {
                                //$to=$this->employeedetails->getMailId($reporting_empcode);
                                $update_array=array('finallinktwo'=>$finallinktwo,'createrstatus'=>'1','checkerstatus'=>'0','approverstatus'=>'0','comment'=>$comment[0],'sendto'=>$mgr,'version_no'=>$version_no,'release_no'=>$revsion_no);
                            }
                }*/ else {
                    //$to=$this->employeedetails->getMailId($mgr);
                    $update_array = array('finallinktwo' => $finallinktwo, 'createrstatus' => '1', 'checkerstatus' => '0', 'approverstatus' => '0', 'comment' => $comment[0], 'version_no' => $version_no, 'release_no' => $revsion_no);
                }
                //update query
                $update = $this->drawing_master->updateseries($update_array, $drawingid[0]);
            } //close for second file upload

            //$filechecked=$this->input->post('filechecked');
            if ($check[0] == 1) {
                $insert = $drawingid[0];
                $cmt = '';
                //code to insert comment into db
                //$comments=array('drawingid'=>$insert,'creater'=>'1','checker'=>'N','approver'=>'N','comment'=>$comment[0],'version_no'=>$version_no[0],'release_no'=>$revsion_no[0],'empcode'=>$this->session->userdata("user_id"));
                $comments = array('drawingid' => $insert, 'dwg_received' => '3', 'creater' => '1', 'checker' => 'N', 'approver' => 'N', 'comment' => $comment[0], 'version_no' => $version_no, 'release_no' => $revsion_no, 'empcode' => $this->session->userdata("user_id"));
                $update = $this->drawing_master->insertcomment($comments);
            }

            //mail code



            //getting all values from db
            $maillist = $this->drawing_master->getmaillist($drawingid[0]);

            //display multiple records from db
            foreach ($maillist as $maildetail)

                $cmt = $maildetail->comment;
            if ($cmt != '') {
                $cmt = $maildetail->comment;
            } else {
                $cmt = 'No comment';
            }

            //$from=$this->employeedetails->getMailId($user_id);
            //$from1=$this->employeedetails->getMailId($this->session->userdata("user_id")); 
            $from = $this->employeedetails->getMailId($this->session->userdata("user_id"));
            $to = $this->employeedetails->getMailId($this->input->post('assign_to'));
            //$from="srikanth_p@medha.com";   
            //$to="srikanth_p@medha.com";
            $subject = '';
            $subject = 'Drawings For Approval';
            $bcc = '';
            $cc = $from;
            $body = '';
            $body .= '<html><body style="background-color: #F8F8FF; ">';
            $body .= '<i>Dear Sir/Madam,</i><br /></br>';
            $body .= 'I have released the Drawing No';
            $body .= '<br /><br /><table border="1" cellpadding="0" cellspacing="0">
               <tr style="background-color: #e3e3e3;">
                <td align="center"><b>Index</b></td>
                <td align="center"><b>Emp Name</b></td>
                <td align="center"><b>DWG No</b></td>
                <td align="center"><b>SAP No</b></td>
                <td align="center"><b>Drawing Name</b></td>
                <td align="center"><b>Project Name</b></td>             
                <td align="center"><b>Size</b></td>
                <td align="center"><b>Std Part</b></td>
                <td align="center"><b>Comments</b></td>
                </tr>';
            $body .= '<tr style="">
                <td align="center">' . $maildetail->unit_no . '</td>
                <td align="center">' . $this->employeedetails->getName($maildetail->empcode) . '</td>
                <td align="center">' . $maildetail->final . '</td>
                <td align="center">' . $maildetail->sapfinal . '</td>
                <td align="center">' . $maildetail->drawingname . '</td>
                <td align="center">' . $maildetail->projectname . '</td>
                <td align="center">' . $maildetail->size . '</td>
                <td align="center">' . $maildetail->stdpart . '</td>
                <td align="center">' . $cmt . '</td>
                </tr>';
            $body .= '</table>';
            $body .= '</br>Please review and release the drawing in MPLM module.';
            $body .= '<br><br>Thanks & Regards,<br>';
            $body .= '<em>' . $this->employeedetails->getName($user_id) . '</em>';
            $body .= '</body></html>';
            $mailArray = array('from' => $from, 'to' => $to, 'cc' => $cc, 'bcc' => $bcc, 'subject' => $subject, 'body' => $body);
            $this->utilities->sendingmail($mailArray);
            unset($to, $cc, $bcc, $subject, $body);
        } //if close 
        redirect('drawing/newversion');

    } //*********  END OF FUNCTION  ********
    function newrevision()
    {
        $data['title'] = "New Release";
        $data['empcode'] = $this->session->userdata("user_id");
        $data['employeedetails'] = $this->employeedetails->getEmployeeName($this->session->userdata("user_id"));
        $data['empDept'] = $this->employeedetails->getDept($this->session->userdata("user_id"));
        $data['navigationmenu'] = $this->navigationmenu->navigationTabs();
        $this->load->view('header', $data);
        $nav_tools['tr'] = "";
        $titleData['title'] = "New Release";
        $this->load->view('title', $titleData);

        //get values from view
        $final = $this->input->post('final');
        $sapfinal = $this->input->post('sapfinal');

        //getting values from db
        $getlist = $this->drawing_master->getlist($final, $sapfinal, 1);


        if (count($getlist) > 0) {

            foreach ($getlist as $list)
                if (!empty($list->checkercode)) {
                    $nav_tools['assign_to'] = $list->checkercode;
                } else if (!empty($list->approvercode)) {
                    $nav_tools['assign_to'] = $list->approvercode;
                }
            $nav_tools['tr'] .= "<tr><style>input[type=file]{width :300px;}</style>
                <td>" . $list->unit_no . "</td>
                <td><a class='fancybox fancybox.ajax' href='" . base_url() . "/index.php/drawing/history/" . $list->drawingid . "'>" . $list->drawingname . "</a></td>
                <td>" . $list->projectname . "</td>        
                <td>" . $list->size . "</td>
                <td>" . $list->stdpart . "</td>
                <td>" . $list->final . "</td>
                <td>" . $list->sapfinal . "</td>
                <td><input type='checkbox' id='check' name='check' disabled=''  /><input type='hidden'  id='drawingid' name='drawingid[]' value='$list->drawingid' /><input type='hidden'  id='ischecked' name='ischecked[]' value='0' /><input type='hidden' id='version_no' name='version_no[]' value='" . $list->version_no . "' /><input type='hidden' id='release_no' name='release_no[]' value='" . $list->release_no . "' /></td>
                <td><input type='text'   id='comment' name='comment[]'   /></td>                
                <td><input type='file' id='finallinkone' hidden='' name='finallinkone' onchange='enableone();'  />
                    <input type='button' id='finalkone'  name='finalone' value='Browse'  onclick='callfileone(this.parentNode.parentNode.rowIndex);'/></td>
                <td><input type='file' id='finallinktwo' hidden='' onchange='enabletwo();' name='finallinktwo'   />
                    <input type='button' id='finalktwo' name='finalktwo' value='Browse'  onclick='callfiletwo(this.parentNode.parentNode.rowIndex);'/></td>
                <script>  
                     function callfileone(val){ //var val=val+1;
                                                 $('#finallinkone').click();       
                                              }
                     function callfiletwo(val){ //var val=val+1;
                                                $('#finallinktwo').click();
                                              }
                     function enableone(){  
                            var color1=document.getElementById('finalkone');
                            color1.style.backgroundColor='lightgreen';
                                               $('#check').attr('checked',true);
                                               $('#check').attr('disabled',false);
                                               $('#ischecked').val(1);
                                          }
                     function enabletwo(){ 
                            var color2=document.getElementById('finalktwo');
                            color2.style.backgroundColor='lightgreen';
                                               $('#check').attr('checked',true);
                                               $('#check').attr('disabled',false);
                                               $('#ischecked').val(1);
                                          }
                 </script> 
                <td>" . $list->version_no . "</td>
                <td>" . $list->release_no . "</td>
                <script>
                $(document).ready(function()
                { 
                
                    $('#check').change(function()
                       {
                        if($(this).is(':checked')){ $('#ischecked').val(1); }
                        else{ $('#ischecked').val(0); } 
                        });                       
                });
                </script>                 
        </tr>";
        } else {
            $nav_tools['assign_to'] = '';
            $nav_tools['tr'] .= "<tr><td colspan=12 style=color:#f00;  >Drawing number is wrong please enter correct Drawing number</td></tr>";
        }
        if ($this->session->userdata("user_id") != '') {
            $this->load->view('newrevision', $nav_tools);
        } else {
            $this->load->view('error');
        }
        $this->load->view('footer');
    } //***********  END OF FUNCTION ********
    function history()
    {
        $nav_tools['tmain'] = "";
        $nav_tools['tr'] = "";
        $i = 1;
        $drawingid = $this->uri->segment(3);
        $gethistory = $this->drawing_master->gethistory($drawingid);
        $getmain = $this->drawing_master->getmaillist($drawingid);
        foreach ($getmain as $hlist)
            $nav_tools['tmain'] .= "<tr>
                <td>" . $this->employeedetails->getName($hlist->empcode) . "</td>
                <td>" . date('d-m-Y H:i:s', strtotime($hlist->saveddate)) . "</td>        
                <td>" . $this->employeedetails->getAssRole($hlist->empcode) . "  ---  Saved  </td>
                <td>V0</td>
                <td>R0</td>
                <td>Drawing Saved</td>
                </tr>";
        foreach ($gethistory as $list) {
            if ($list->comment != '') {
                $comment = $list->comment;
            } else {
                $comment = 'No comment';
            }
            if ($list->creater == 1) {
                $status = 'Released';
            } elseif ($list->checker == 1) {
                $status = 'Reviewed';
            } elseif ($list->approver == 1) {
                $status = 'Approved';
            } else {
                $status = 'Rejected';
            }
            $nav_tools['tr'] .= "<tr>
                <td>" . $this->employeedetails->getName($list->empcode) . "</td>
                <td>" . date('d-m-Y H:i:s', strtotime($list->date)) . "</td>        
                <td>" . $this->employeedetails->getAssRole($list->empcode) . '  ---  ' . $status . "</td>
                <td>" . $list->version_no . "</td>
                <td>" . $list->release_no . "</td>
                <td>" . $comment . "</td>
                </tr>";
            $i++;
        }
        $this->load->view('drawinghistory', $nav_tools);
    }
    function drawingreport()
    {
        $data['title'] = "Drawing Report";
        $data['empcode'] = $this->session->userdata("user_id");
        $data['employeedetails'] = $this->employeedetails->getEmployeeName($this->session->userdata("user_id"));
        $data['empDept'] = $this->employeedetails->getDept($this->session->userdata("user_id"));
        $data['navigationmenu'] = $this->navigationmenu->navigationTabs();
        $this->load->view('header', $data);

        $titleData['title'] = "Drawing Report";
        $this->load->view('title', $titleData);

        $nav_tools['tr'] = "";


        if ($this->input->post('fromdate') != '') {
            $nav_tools['fromdate'] = $this->utilities->getDateTextField('fromdate', $this->utilities->getDateFormat($this->input->post('fromdate'), "-", "-"));
        } else {
            $nav_tools['fromdate'] = $this->utilities->getDateTextField('fromdate', '');
        }
        if ($this->input->post('todate') != '') {
            $nav_tools['todate'] = $this->utilities->getDateTextField('todate', $this->utilities->getDateFormat($this->input->post('todate'), "-", "-"));
        } else {
            $nav_tools['todate'] = $this->utilities->getDateTextField('todate', '');
        }
        $nav_tools['project'] = $this->utilities->selectionBox(
            array(
                'select_name' => 'project',
                'select_id' => 'project',
                'select_width' => 150,
                'select_size' => 3,
                'select_multiple' => false,
                'tables' => array(0 => 'projects'),
                'table_fields' => array(
                    array('projects', 'project_no'),
                    array('projects', 'project')
                ),
                'default_condition' => 'projects.`delete1`="0" and projects.`ecm_sts`="ECM"  and SUBSTR(`link`,3,1) = "1" ',
                'condition' => ' ',
                'order_by' => array(array('projects', 'project', 'ASC')),
                'search' => false,
                'search_fields' => '',
                'selected_value' => $this->input->post('project'),
                'debug' => false,
                'required' => ''
            )
        );
        $nav_tools['category'] = $this->utilities->selectionBox(
            array(
                'select_name' => 'category',
                'select_id' => 'category',
                'select_width' => 150,
                'select_size' => 3,
                'select_multiple' => false,
                'tables' => array(0 => 'drawing_category'),
                'table_fields' => array(
                    array('drawing_category', 'category'),
                    array('drawing_category', 'categoryname')
                ),
                'default_condition' => 'drawing_category.`delete`="0"',
                'condition' => ' ',
                'order_by' => array(array('drawing_category', 'categoryname', 'ASC')),
                'search' => false,
                'search_fields' => '',
                'selected_value' => $this->input->post('category'),
                'debug' => false,
                'required' => ''
            )
        );
        $auth = 0;
        $nav_tools['empcode'] = $this->input->post('emp_code');
        $nav_tools['sizetype'] = $this->input->post('sizetype');
        $nav_tools['ref'] = $this->input->post('ref');
        $nav_tools['final'] = $this->input->post('final');
        $nav_tools['createrstatus'] = $this->input->post('createrstatus');
        $nav_tools['checkerstatus'] = $this->input->post('checkerstatus');
        $nav_tools['approverstatus'] = $this->input->post('approverstatus');
        $nav_tools['totstatus'] = $this->input->post('totstatus');
        $nav_tools['field'] = "createrstatus";
        $createrstatus = "createrstatus";

        $records = 10;
        $nav_tools['records'] = $records;
        $sel = $this->input->post('page');
        $limit = $this->input->post('limitval');

        if ($this->uri->segment(3) == 'show') {
            $limit = 0;
            $sel = '';
        } else if ($this->uri->segment(3) == 'prev') {
            $limit = $limit - $records;
            $sel = $limit / $records;
        } else if ($this->uri->segment(3) == 'next') {
            $limit = $limit + $records;
            $sel = $limit / $records;
        } else if ($this->uri->segment(3) == 'pageselection') {
            $limit = $sel * $records;
        }

        if ($sel == '') {
            $nav_tools['sel'] = $limit + 1;
        } else {
            $nav_tools['sel'] = $sel * $records;
        }

        $page = $records;

        $getAdminList = $this->drawing_master->getreport($records, $limit);

        $i = 1;
        foreach ($getAdminList as $list) {
            $cat = $this->drawing_master->categorycode($list->category);
            foreach ($cat as $cat_list)
                if ($list->createrstatus == 1) {
                    $createrstatus = "checked";
                } else {
                    $createrstatus = "unchecked";
                }
            if ($list->checkerstatus == 1) {
                $checkerstatus = "checked";
            } else {
                $checkerstatus = "unchecked";
            }
            if ($list->approverstatus == 1) {
                $approverstatus = "checked";
            } else {
                $approverstatus = "unchecked";
            }
            if ($list->totstatus == 1) {
                $totstatus = "checked";
            } else {
                $totstatus = "unchecked";
            }
            $nav_tools['tr'] .= "<tr>
                <td>" . $list->unit_no . "</td>
                <td title='" . $list->drawingname . "'><a class='fancybox fancybox.ajax' href='" . base_url() . "/index.php/drawing/history/" . $list->drawingid . "'>" . substr($list->drawingname, 0, 40) . "</a></td>
                <td>" . $list->projectname . "</td>        
                <td>" . $cat_list->categoryname . "</td>
                <td>" . $list->size . "</td>
                <td>" . $list->stdpart . "</td>
                <td>" . $list->final . "</td>
                <td>" . $list->sapfinal . "</td>
                <td><input type='checkbox' id='crecter' name='crecter[]' " . $createrstatus . " disabled  /></td>  
                <td><input type='checkbox' id='checker' name='checker[]' " . $checkerstatus . " disabled  /></td>
                <td><input type='checkbox' id='approver' name='approver[]' " . $approverstatus . " disabled  /></td>
                <td title='" . $list->finallinkone . "'><a href='" . base_url() . "/index.php/drawing/downloadfile/" . $list->drawingid . "'>" . substr(strtolower($list->finallinkone), 0, 30) . "</a></td>
                <td title='" . $list->finallinktwo . "'><a href='" . base_url() . "/index.php/drawing/downloaddwg/" . $list->drawingid . "'>" . substr(strtolower($list->finallinktwo), 0, 30) . "</a></td>
                <td>" . $list->version_no . "</td>
                <td>" . $list->release_no . "</td>
                <td><input type='checkbox' id='checker' name='checker[]' " . $totstatus . " disabled  /></td>
               
</tr>";

            $i++;
        }

        $nav_tools['limit'] = $limit;
        $tot = $this->drawing_master->record_count('drawing_entry');
        $nav_tools['tot'] = $this->drawing_master->record_count('drawing_entry');
        $i = 1;
        $nav_tools['selecttot'] = '<option value="">' . $i . '</option>';
        while ($page < $tot) {
            if ($i == $sel) {
                $nav_tools['selecttot'] .= "<option value='" . $i . "' selected='selected'>" . ($i + 1) . "</option>";
            } else {
                $nav_tools['selecttot'] .= "<option value='" . $i . "'>" . ($i + 1) . "</option>";
            }
            $i++;
            $page = $page + $records;
        }
        $nav_tools['total'] = $i - 1;
        $nav_tools['table_cnt'] = $tot / $records;

        $getcode = $this->employeedetails->getDeptCode($this->session->userdata("user_id"));
        if ($getcode == '1212' || $getcode == '1220' || $getcode == '1211' || $getcode == '1307' || $getcode == '1318' || $getcode == '1319' || $getcode == '1320') {
            $this->load->view('drawingreport', $nav_tools);
        } else {
            $this->load->view('error');
        }
        $this->load->view('footer');
    }
    function excelReport()
    {
        $this->load->library("PHPExcel");
        $phpExcel = new PHPExcel();
        $prestasi = $phpExcel->setActiveSheetIndex(0);
        //merger
        $phpExcel->getActiveSheet()->mergeCells('A1:J1');
        //manage row hight
        $phpExcel->getActiveSheet()->getRowDimension(1)->setRowHeight(25);

        $styleArray = array(
            'alignment' => array(
                'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER,
                'vertical' => PHPExcel_Style_Alignment::VERTICAL_CENTER,
            ),
        );
        $phpExcel->getActiveSheet()->getStyle('A1')->getFont()->setBold(true);
        $phpExcel->getActiveSheet()->getStyle('A1:J1')->applyFromArray($styleArray);

        //border
        $styleArray1 = array('borders' => array('allborders' => array('style' => PHPExcel_Style_Border::BORDER_THIN)));

        //background
        $styleArray12 = array('fill' => array('type' => PHPExcel_Style_Fill::FILL_SOLID, 'startcolor' => array('rgb' => 'FFEC8B', ), ), );

        //freeepane
        $phpExcel->getActiveSheet()->freezePane('A3');

        $phpExcel->getActiveSheet()->getColumnDimension('A')->setWidth(5);
        $phpExcel->getActiveSheet()->getColumnDimension('B')->setWidth(25);
        $phpExcel->getActiveSheet()->getColumnDimension('C')->setWidth(25);
        $phpExcel->getActiveSheet()->getColumnDimension('D')->setWidth(25);
        $phpExcel->getActiveSheet()->getColumnDimension('E')->setWidth(5);
        $phpExcel->getActiveSheet()->getColumnDimension('F')->setWidth(5);
        $phpExcel->getActiveSheet()->getColumnDimension('G')->setWidth(15);
        $phpExcel->getActiveSheet()->getColumnDimension('H')->setWidth(15);
        $phpExcel->getActiveSheet()->getColumnDimension('I')->setWidth(5);
        $phpExcel->getActiveSheet()->getColumnDimension('J')->setWidth(5);

        $prestasi->setCellValue('A1', 'Drawing Report');
        $phpExcel->getActiveSheet()->getStyle('A2:J2')->applyFromArray($styleArray);
        $phpExcel->getActiveSheet()->getStyle('A2:J2')->applyFromArray($styleArray1);
        $phpExcel->getActiveSheet()->getStyle('A2:J2')->applyFromArray($styleArray12);
        $prestasi->setCellValue('A2', 'Index No');
        $prestasi->setCellValue('B2', 'Drawing Name');
        $prestasi->setCellValue('C2', 'Project Name');
        $prestasi->setCellValue('D2', 'Category');
        $prestasi->setCellValue('E2', 'Size');
        $prestasi->setCellValue('F2', 'Std');
        $prestasi->setCellValue('G2', 'Final');
        $prestasi->setCellValue('H2', 'Sapfinal');
        $prestasi->setCellValue('I2', 'V.No');
        $prestasi->setCellValue('J2', 'R.No');

        $query = $this->drawing_master->getreport('1000', 0);
        $no = 0;
        $rowexcel = 2;
        foreach ($query as $row) {
            $cat = $this->drawing_master->categorycode($row->category);
            foreach ($cat as $cat_list)
                $no++;
            $rowexcel++;
            $phpExcel->getActiveSheet()->getStyle('A' . $rowexcel . ':J' . $rowexcel)->applyFromArray($styleArray);
            $phpExcel->getActiveSheet()->getStyle('A' . $rowexcel . ':J' . $rowexcel)->applyFromArray($styleArray1);
            $prestasi->setCellValue('A' . $rowexcel, $row->unit_no);
            $prestasi->setCellValue('B' . $rowexcel, $row->drawingname);
            $prestasi->setCellValue('C' . $rowexcel, $row->projectname);
            $prestasi->setCellValue('D' . $rowexcel, $cat_list->categoryname);
            $prestasi->setCellValue('E' . $rowexcel, $row->size);
            $prestasi->setCellValue('F' . $rowexcel, $row->stdpart);
            $prestasi->setCellValue('G' . $rowexcel, $row->final);
            $prestasi->setCellValue('H' . $rowexcel, $row->sapfinal);
            $prestasi->setCellValue('I' . $rowexcel, $row->version_no);
            $prestasi->setCellValue('J' . $rowexcel, $row->release_no);
        }

        $prestasi->setTitle('DRAWING REPORT');
        //$prestasi->$this->sample();
        header("Content-Type: application/vnd.ms-excel");
        header("Content-Disposition: attachment; filename=\"DrawingReport.xls\"");
        header("Cache-Control: max-age=0");
        $objWriter = PHPExcel_IOFactory::createWriter($phpExcel, "Excel5");
        $objWriter->save("php://output");
    }
    function Masters()
    {
        $final = $this->uri->segment(3);
        $getFields_qry = $this->drawing_master->Masters($final);
        if (empty($getFields_qry)) {
            echo "error";
        } else {
            foreach ($getFields_qry as $getFields)
                ;
            $final = $getFields->final;
            $sapfinal = $getFields->sapfinal;
            $drawingid = $getFields->drawingid;
            echo $final . "$" . $sapfinal . "$" . $drawingid;
        }
    }
    function getname()
    {
        $final = $this->uri->segment(4);
        $getFields_qry = $this->employeedetails->getEmployeeName($final);
        if (empty($getFields_qry) || $this->session->userdata("user_id") == $final) {
            echo "error";
        } else {
            foreach ($getFields_qry as $getFields)
                ;
            $empname = $getFields->empname;
            echo $empname;
        }
    }
    function duplicate()
    { //echo 'hello';
        $drawingid = $this->uri->segment(3);
        if (!empty($drawingid)) {
            $drawingid = $drawingid;
        } else {
            $drawingid = 0;
        }
        //        $name=str_replace('%20', ' ',$name);
//        $nam1=explode('010',$name);
        $nam1 = $this->input->post('Jarrval');
        $val = "'" . implode("','", $nam1) . "'";

        $getFields_qry = $this->drawing_master->duplicateName($val, $drawingid);
        $arr_names = array();
        $msg = '';
        //print_r($name);
        if (empty($getFields_qry)) {
            $msg = 1;
        } else {
            foreach ($getFields_qry as $getFields) {
                array_push($arr_names, $getFields->drawingname);
            }

            $msg = 'Drawing name ' . implode(',', $arr_names) . ' is already exits';
        }
        $array = array('msg' => $msg);
        echo json_encode($msg);
        return;
    }
    function drawingedit()
    {
        $data['title'] = "Drawing Edit";
        $data['empcode'] = $this->session->userdata("user_id");
        $data['employeedetails'] = $this->employeedetails->getEmployeeName($this->session->userdata("user_id"));
        $data['empDept'] = $this->employeedetails->getDept($this->session->userdata("user_id"));
        $data['navigationmenu'] = $this->navigationmenu->navigationTabs();
        $this->load->view('header', $data);

        $titleData['title'] = "DrawingEdit";
        $this->load->view('title', $titleData);

        $nav_tools['tr'] = "";
        $nav_tools['empcode'] = $this->session->userdata("user_id");//storage
        $nav_tools['empname'] = $this->employeedetails->getName($this->session->userdata("user_id"));
        $nav_tools['empdept'] = $this->employeedetails->getDept($this->session->userdata("user_id"));

        $drawingid = $this->uri->segment(3);
        $getFields_qry = $this->drawing_master->getmaillist($drawingid);
        foreach ($getFields_qry as $list)
            $nav_tools['drawingname'] = $list->drawingname;
        $nav_tools['drawingid'] = $list->drawingid;
        $nav_tools['created'] = $list->empcode;
        $nav_tools['stdpart'] = $list->stdpart;
        $nav_tools['size'] = $list->size;
        $nav_tools['totstatus'] = $list->totstatus;
        $nav_tools['approverstatus'] = $list->approverstatus;
        $nav_tools['hidden_project'] = $list->projectid;
        $nav_tools['hidden_size'] = $list->sizetype;
        $nav_tools['finallinkone'] = $list->finallinkone;
        $nav_tools['finallinktwo'] = $list->finallinktwo;

        $nav_tools['projectid'] = $this->utilities->selectionBox(
            array(
                'select_name' => 'projectid',
                'select_id' => 'projectid',
                'select_width' => 150,
                'select_size' => 3,
                'select_multiple' => false,
                'tables' => array(0 => 'projects'),
                'table_fields' => array(
                    array('projects', 'project_no'),
                    array('projects', 'project')
                ),
                'default_condition' => 'projects.`delete1`="0"  and projects.`ecm_sts`="ECM"  and SUBSTR(`link`,3,1) = "1" ',
                'condition' => ' ',
                'order_by' => array(array('projects', 'project', 'ASC')),
                'search' => false,
                'search_fields' => '',
                'selected_value' => $list->projectid,
                'debug' => false,
                'required' => ''
            )
        );

        $getcode = $this->employeedetails->getDeptCode($this->session->userdata("user_id"));
        if ($getcode == '1212' || $getcode == '1220' || $getcode == '1211' || $getcode == '1307' || $getcode == '1318' || $getcode == '1319' || $getcode == '1320') {
            $this->load->view('drawing_edit', $nav_tools);
        } else {
            $this->load->view('error');
        }
        $this->load->view('footer');
    }
    function drawing_update()
    {
        $drawingid = $this->input->post('drawingid');
        $drawingname = $this->input->post('drawingname');
        $size = $this->input->post('size');
        $stdpart = $this->input->post('stdpart');
        $projectid = $this->input->post('projectid');
        if (empty($size)) {
            $size = $this->input->post('hidden_size');
        }
        if (empty($projectid)) {
            $projectid = $this->input->post('hidden_project');
        }
        $projectname = $this->drawing_master->getprojectname($projectid);
        foreach ($projectname as $projectname_list)//print_r($projectname_list);

            if ($size == "A") {
                $type = "A4";
            } elseif ($size == "B") {
                $type = "A3";
            } elseif ($size == "C") {
                $type = "A2";
            } elseif ($size == "D") {
                $type = "A1";
            } else {
                $type = "A0";
            }
        //$drawingid=7;
        if ($drawingid > 9999) {
            $dwg_serires = $drawingid;
        } elseif ($drawingid > 999) {
            $dwg_serires = '0' . $drawingid;
        } elseif ($drawingid > 99) {
            $dwg_serires = '00' . $drawingid;
        } elseif ($drawingid > 9) {
            $dwg_serires = '000' . $drawingid;
        } elseif ($drawingid > 0) {
            $dwg_serires = '0000' . $drawingid;
        }
        $format = substr($projectname_list->project, 1, 1) . substr($projectname_list->project, 3, strlen($projectname_list->project));

        $final = $size . '-' . $format . '-' . $dwg_serires; //exit();
        $list_select = $this->drawing_master->getmaillist($drawingid);
        foreach ($list_select as $values)
            $del_file1 = $values->finallinkone;
        $del_file2 = $values->finallinktwo;
        //print_r($update_array);
        $pdfpath = getcwd() . '/application/views/attachments/DRAWING/PDF';
        $dwgpath = getcwd() . '/application/views/attachments/DRAWING/DWG';
        $field_name1 = "finallinkone";
        $field_name2 = "finallinktwo";
        if (@$_FILES['finallinkone']['name'] != '') {

            if (!empty($del_file1)) {
                unlink($pdfpath . '/' . $del_file1);
            }

            $config['upload_path'] = $pdfpath;
            $config['allowed_types'] = 'pdf|PDF';
            $this->load->library('upload', $config);
            $this->upload->initialize($config);
            $this->upload->do_upload($field_name1);
            $file_data = $this->upload->data();
            $finallinkone = $file_data['file_name'];
            $update_array = array(
                'drawingname' => $drawingname,
                'size' => $type,
                'sizetype' => $size,
                'stdpart' => $stdpart,
                'projectid' => $projectid,
                'projectname' => $projectname_list->project,
                'finallinkone' => $finallinkone,
                'final' => $final
            );//print_r($update_array);
            if ($drawingid != '' && $drawingid > 0) {
                $insert = $this->drawing_master->updateseries($update_array, $drawingid);
            }
        }

        if (@$_FILES['finallinktwo']['name'] != '') {

            if (!empty($del_file2)) {
                unlink($dwgpath . '/' . $del_file2);
            }

            $config['upload_path'] = $dwgpath;
            $config['allowed_types'] = '*';
            $this->load->library('upload', $config);
            $this->upload->initialize($config);
            $this->upload->do_upload($field_name2);
            $file_data = $this->upload->data();
            $finallinktwo = $file_data['file_name'];

            $update_array = array(
                'drawingname' => $drawingname,
                'size' => $type,
                'sizetype' => $size,
                'stdpart' => $stdpart,
                'projectid' => $projectid,
                'projectname' => $projectname_list->project,
                'finallinktwo' => $finallinktwo,
                'final' => $final
            );//print_r($update_array);
            if ($drawingid != '' && $drawingid > 0) {
                $insert = $this->drawing_master->updateseries($update_array, $drawingid);
            }
        }

        if (@$_FILES['finallinkone']['name'] == '' && @$_FILES['finallinktwo']['name'] == '') {
            $update_array = array(
                'drawingname' => $drawingname,
                'size' => $type,
                'sizetype' => $size,
                'stdpart' => $stdpart,
                'projectid' => $projectid,
                'projectname' => $projectname_list->project,
                'final' => $final
            ); //print_r($update_array);
            if ($drawingid != '' && $drawingid > 0) {
                $insert = $this->drawing_master->updateseries($update_array, $drawingid);
            }
        }


        redirect('drawing/drawingrelease');
    }

    function testingfrom()
    {
        $this->load->view('testingdraw');
        ///var_dump($_SERVER);
        echo "<a href='H:\hodata\DATABASE\EDP\SAP\WORKING\Srikanth_Palnati\Technical_Doc\Tech-RIW.odt'>file</a>";
        //        if($this->uri->segment(3)=="true"){
//            echo $this->input->post('tmp_file_path');
////            echo $_FILES['file']['type'];
////            $file=realpath($_FILES['file']['tmp_name']);
////            echo "<br>".$file;
//        }
    }


} //End of class

?>