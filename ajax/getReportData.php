<?php
#region require Database Connetions
require_once '../Includes/formsdb.php';
require_once '../Includes/dbconnectkdtph.php';
#endregion

#region initialize variables
$firstDay = date("Y-m-01");
$lastDay = date("Y-m-16");
$ymSel = $firstDay;
if (isset($_REQUEST['ymSel'])) {
    $ymSel = $_REQUEST['ymSel'];
}
$firstDay = date("Y-m-01", strtotime($ymSel));
$lastDay = date("Y-m-16", strtotime($ymSel));
$cutOff = "First Half";
if (isset($_REQUEST['cutOff'])) {
    $cutOff = $_REQUEST['cutOff'];
}
if ($cutOff == "Second Half") {
    $lastDay = date('Y-m-d', strtotime($firstDay . '+ 1 month'));
    $firstDay = date("Y-m-16", strtotime($ymSel));
}
if ($cutOff == "Monthly") {
    $lastDay = date('Y-m-d', strtotime($firstDay . '+ 1 month'));
}
$dateCompare = "l_edate >= '$firstDay' AND l_sdate<'$lastDay'";

$memSel = array();
if (isset($_REQUEST['memSel'])) {
    $memSel = $_REQUEST['memSel'];
}
$dataArray = array();
//const hdg = ['55||sl_02_0,vl_05_1,vl_04_0','243||vl_02_0'];
#endregion

#region Query
foreach ($memSel as $mems) {
    $daItem = "$mems||";
    $leaveQuery = "SELECT * FROM leave_info WHERE l_eid=:mems AND $dateCompare AND l_remarks=1 ORDER BY l_sdate";
    $leaveStatement = $conn->prepare($leaveQuery);
    $leaveStatement->execute([":mems" => $mems]);
    $memLArr = $leaveStatement->fetchAll();
    foreach ($memLArr as $memLeaves) {
        $lDayType = $memLeaves['l_dtype'];
        $lType = $memLeaves['l_type'];
        $lStartDate = $memLeaves['l_sdate'];
        $lEndDate = $memLeaves['l_edate'];
        $lDuration = 0.5;
        if ($lDayType == "0") {
            $lDuration = getDuration($lStartDate, $lEndDate);
        }
        $lwop = $memLeaves['l_lwop'];
        $m1 = date("Y-m", strtotime($lStartDate));
        $m2 = date("Y-m", strtotime($lEndDate));
        $firstDayNextMonth = date("Y-m-01", strtotime($lEndDate));
        $lastDayThisMonth = date("Y-m-t", strtotime($lStartDate));
        #region LUMA
        // $remains = $lDuration - $lwop;
        // if ($lDuration >= 1) {
        //     while (strtotime($lStartDate) <= strtotime($lEndDate)) {
        //         $lCount = 1;
        //         if (isWorkDay($lStartDate)) {
        //             $dday = date("d", strtotime($lStartDate));
        //             if ($remains < 1) {
        //                 if ($remains >= 0) {
        //                     $lCount = 1 - $remains;
        //                 }
        //                 $lCount = - ($lCount);
        //             }
        //             $remains--;
        //             if (strtotime($lStartDate) < strtotime($lastDay) && strtotime($lStartDate) >= strtotime($firstDay)) {
        //                 $daItem .= $lType . "_" . $dday . "_" . $lDayType . "_" . $lCount . ",";
        //             }
        //         }
        //         $lStartDate = date("Y-m-d", strtotime($lStartDate . "+ 1 day"));
        //     }
        // } else {
        //     if (isWorkDay($lStartDate)) {
        //         $dday = date("d", strtotime($lStartDate));
        //         $lCount = 0.5;
        //         if ($lwop > 0) {
        //             // $lType="lwop";
        //             $lCount = - ($lwop);
        //         }
        //         $daItem .= $lType . "_" . $dday . "_" . $lDayType . "_" . $lCount . ",";
        //     }
        // }
        #endregion
        #region Bago
        // if ($lDayType != "0") {
        //     if (isWorkDay($lStartDate)) {
        //         $dday = date("d", strtotime($lStartDate));
        //         $lCount = 0.5;
        //         if ($lwop > 0) {
        //             $lCount = - ($lwop);
        //         }
        //         $daItem .= $lType . "_" . $dday . "_" . $lDayType . "_" . $lCount . ",";
        //     }
        // } else {
        //     if ($lDuration == $lwop) {
        //         $lCount = -1;
        //         while (strtotime($lStartDate) <= strtotime($lEndDate)) {
        //             if (isWorkDay($lStartDate)) {
        //                 $dday = date("d", strtotime($lStartDate));
        //                 if (strtotime($lStartDate) < strtotime($lastDay) && strtotime($lStartDate) >= strtotime($firstDay)) {
        //                     $daItem .= $lType . "_" . $dday . "_" . $lDayType . "_" . $lCount . ",";
        //                 }
        //             }
        //             $lStartDate = date("Y-m-d", strtotime($lStartDate . "+ 1 day"));
        //         }
        //     } else {
        //         $remains = $lDuration - $lwop;
        //         if ($m1 == $m2) {
        //             while (strtotime($lStartDate) <= strtotime($lEndDate)) {
        //                 $lCount = 1;
        //                 if (isWorkDay($lStartDate)) {
        //                     $dday = date("d", strtotime($lStartDate));
        //                     if ($remains < 1) {
        //                         if ($remains >= 0) {
        //                             $lCount = 1 - $remains;
        //                         }
        //                         $lCount = - ($lCount);
        //                     }
        //                     $remains--;
        //                     if (strtotime($lStartDate) < strtotime($lastDay) && strtotime($lStartDate) >= strtotime($firstDay)) {
        //                         $daItem .= $lType . "_" . $dday . "_" . $lDayType . "_" . $lCount . ",";
        //                     }
        //                 }
        //                 $lStartDate = date("Y-m-d", strtotime($lStartDate . "+ 1 day"));
        //             }
        //         } else {
        //             $m2lwop = 0;
        //             while (strtotime($firstDayNextMonth) <= strtotime($lEndDate)) {
        //                 $lCount = 1;
        //                 $disDuration = getDuration($firstDayNextMonth, $lEndDate);
        //                 $remain = $remains - $disDuration;
        //                 if (isWorkDay($lEndDate)) {
        //                     $dday = date("d", strtotime($lEndDate));
        //                     if ($disDuration > 1) {
        //                         $remain = $disDuration - 1.25;
        //                         if ($remain > 0) {
        //                             if ($remain < 1) {
        //                                 $lCount = $remain;
        //                             }
        //                             $m2lwop += $lCount;
        //                             $lCount = - ($lCount);
        //                         }
        //                     } else {
        //                         $m2lwop = 0;
        //                         $lCount = 1;
        //                     }
        //                 }
        //                 if (strtotime($lEndDate) < strtotime($lastDay) && strtotime($lEndDate) >= strtotime($firstDay)) {
        //                     $daItem .= $lType . "_" . $dday . "_" . $lDayType . "_" . $lCount . ",";
        //                 }
        //                 $lEndDate = date("Y-m-d", strtotime($lEndDate . "- 1 day"));
        //             }
        //             while (strtotime($lStartDate) <= strtotime($lastDayThisMonth)) {
        //                 $lwopRem = $lwop - $m2lwop;
        //                 $m1Dur = getDuration($lStartDate, $lastDayThisMonth);
        //                 $rem = $m1Dur - $lwopRem;
        //                 $lCount = 1;
        //                 if (isWorkDay($lStartDate)) {
        //                     $dday = date("d", strtotime($lStartDate));
        //                     if ($rem < 1) {
        //                         if ($rem >= 0) {
        //                             $lCount = 1 - $rem;
        //                         }
        //                         $lCount = - ($lCount);
        //                     }
        //                     $rem--;
        //                 }
        //                 if (strtotime($lStartDate) < strtotime($lastDay) && strtotime($lStartDate) >= strtotime($firstDay)) {
        //                     $daItem .= $lType . "_" . $dday . "_" . $lDayType . "_" . $lCount . ",";
        //                 }
        //                 $lStartDate = date("Y-m-d", strtotime($lStartDate . "+ 1 day"));
        //             }
        //         }
        //     }
        // }
        #endregion
        #region MAS BAGO
        if ($lDayType != "0") {
            if (isWorkDay($lStartDate)) {
                $dday = date("d", strtotime($lStartDate));
                $lCount = 0.5;
                if ($lwop > 0) {
                    $lCount = - ($lwop);
                }
                $daItem .= $lType . "_" . $dday . "_" . $lDayType . "_" . $lCount . ",";
            }
        } else {
            $remains = $lDuration - $lwop;
            if ($remains == 0) {
                while (strtotime($lStartDate) <= strtotime($lEndDate)) {
                    if (isWorkDay($lStartDate)) {
                        $dday = date("d", strtotime($lStartDate));
                        if (strtotime($lStartDate) < strtotime($lastDay) && strtotime($lStartDate) >= strtotime($firstDay)) {
                            $daItem .= $lType . "_" . $dday . "_" . $lDayType . "_" . "-1" . ",";
                        }
                    }
                    $lStartDate = date("Y-m-d", strtotime($lStartDate . " +1 day"));
                }
            } else if ($remains == $lDuration) {
                while (strtotime($lStartDate) <= strtotime($lEndDate)) {
                    if (isWorkDay($lStartDate)) {
                        $dday = date("d", strtotime($lStartDate));
                        if (strtotime($lStartDate) < strtotime($lastDay) && strtotime($lStartDate) >= strtotime($firstDay)) {
                            $daItem .= $lType . "_" . $dday . "_" . $lDayType . "_" . "1" . ",";
                        }
                    }
                    $lStartDate = date("Y-m-d", strtotime($lStartDate . " +1 day"));
                }
            } else {
                if ($m1 == $m2) {
                    while (strtotime($lStartDate) <= strtotime($lEndDate)) {
                        if (isWorkDay($lStartDate)) {
                            $dday = date("d", strtotime($lStartDate));
                            if (strtotime($lStartDate) < strtotime($lastDay) && strtotime($lStartDate) >= strtotime($firstDay)) {
                                if ($remains < 1) {
                                    $daItem .= $lType . "_" . $dday . "_" . $lDayType . "_" . "-1" . ",";
                                    if ($remains > 0) {
                                        $daItem .= $lType . "_" . $dday . "_" . $lDayType . "_" . - (1 - $remains) . ",";
                                    }
                                } else {
                                    $daItem .= $lType . "_" . $dday . "_" . $lDayType . "_" . "1" . ",";
                                }
                            }


                            $remains--;
                        }
                        $lStartDate = date("Y-m-d", strtotime($lStartDate . " +1 day"));
                    }
                } else {
                    $m2lwop = 0;
                    $m2Add = 1.25;
                    #region m2
                    $m2Duration = getDuration($firstDayNextMonth, $lEndDate);
                    if ($m2Duration > 1) {
                        $m2lwop = $m2Duration - $m2Add;
                    }
                    while (strtotime($firstDayNextMonth) <= strtotime($lEndDate)) {
                        if (isWorkDay($lEndDate)) {

                            $dday = date("d", strtotime($lEndDate));
                            if (strtotime($lEndDate) < strtotime($lastDay) && strtotime($lEndDate) >= strtotime($firstDay)) {
                                if ($m2Add < 1) {
                                    $daItem .= $lType . "_" . $dday . "_" . $lDayType . "_" . "-1" . ",";
                                    if ($m2Add > 0) {
                                        $daItem .= $lType . "_" . $dday . "_" . $lDayType . "_" . - (1 - $m2Add) . ",";
                                    }
                                } else {
                                    $daItem .= $lType . "_" . $dday . "_" . $lDayType . "_" . "1" . ",";
                                }
                            }
                        }
                        $m2Add--;
                        $lEndDate = date("Y-m-d", strtotime($lEndDate . " -1 day"));
                    }
                    #endregion
                    #region M1
                    $m1Duration = $lDuration - $m2Duration;
                    $m1lwop = $lwop - $m2lwop;
                    $m1remain = $m1Duration - $m1lwop;
                    while (strtotime($lStartDate) <= strtotime($lastDayThisMonth)) {
                        if (isWorkDay($lStartDate)) {
                            $dday = date("d", strtotime($lStartDate));
                            if (strtotime($lStartDate) < strtotime($lastDay) && strtotime($lStartDate) >= strtotime($firstDay)) {
                                if ($m1remain < 1) {
                                    $daItem .= $lType . "_" . $dday . "_" . $lDayType . "_" . "-1" . ",";
                                    if ($m1remain > 0) {
                                        $daItem .= $lType . "_" . $dday . "_" . $lDayType . "_" . - (1 - $m1remain) . ",";
                                    }
                                } else {
                                    $daItem .= $lType . "_" . $dday . "_" . $lDayType . "_" . "1" . ",";
                                }
                            }


                            $m1remain--;
                        }
                        $lStartDate = date("Y-m-d", strtotime($lStartDate . " +1 day"));
                    }
                    #endregion
                }
            }
        }
        #endregion
    }
    $daItem = rtrim($daItem, ',');
    array_push($dataArray, $daItem);
}
#endregion

#region Functions
function getDuration($sdate, $edate)
{
    $countDur = 0;
    if (!empty($sdate)) {
        while ($sdate <= $edate) {
            if (isWorkDay($sdate)) {
                $countDur++;
            }
            $sdate = date("Y-m-d", strtotime($sdate . "+1 day"));
        }
    }
    return $countDur;
}
function isWorkDay($selDate)
{
    global $connkdt;
    $isWorkday = TRUE;
    if (date('N', strtotime($selDate)) >= 6) {
        $isWorkday = FALSE;
    }
    $workDayQ = "SELECT fldHolidayType FROM kdtholiday WHERE fldDate=:selDate AND fldLocation='KDT'";
    $workDayStmt = $connkdt->prepare($workDayQ);
    $workDayStmt->execute([":selDate" => $selDate]);
    $workDayType = $workDayStmt->fetchColumn();
    if ($workDayStmt->rowCount() > 0) {
        if ($workDayType != "2") {
            $isWorkday = FALSE;
        } else {
            $isWorkday = TRUE;
        }
    }
    return $isWorkday;
}

#endregion
echo json_encode($dataArray);
