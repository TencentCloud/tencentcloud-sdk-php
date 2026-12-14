<?php
/*
 * Copyright (c) 2017-2025 Tencent. All Rights Reserved.
 *
 * Licensed under the Apache License, Version 2.0 (the "License");
 * you may not use this file except in compliance with the License.
 * You may obtain a copy of the License at
 *
 *    http://www.apache.org/licenses/LICENSE-2.0
 *
 * Unless required by applicable law or agreed to in writing, software
 * distributed under the License is distributed on an "AS IS" BASIS,
 * WITHOUT WARRANTIES OR CONDITIONS OF ANY KIND, either express or implied.
 * See the License for the specific language governing permissions and
 * limitations under the License.
 */
namespace TencentCloud\Emr\V20190103\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 任务步骤详情
 *
 * @method string getStage() 获取<p>步骤</p>
 * @method void setStage(string $Stage) 设置<p>步骤</p>
 * @method string getName() 获取<p>步骤名</p>
 * @method void setName(string $Name) 设置<p>步骤名</p>
 * @method boolean getIsShow() 获取<p>是否展示</p>
 * @method void setIsShow(boolean $IsShow) 设置<p>是否展示</p>
 * @method boolean getIsSubFlow() 获取<p>是否子流程</p>
 * @method void setIsSubFlow(boolean $IsSubFlow) 设置<p>是否子流程</p>
 * @method string getSubFlowFlag() 获取<p>子流程标签</p>
 * @method void setSubFlowFlag(string $SubFlowFlag) 设置<p>子流程标签</p>
 * @method integer getStatus() 获取<p>步骤运行状态：0:未开始 1:进行中 2:已完成 3:部分完成  -1:失败</p>
 * @method void setStatus(integer $Status) 设置<p>步骤运行状态：0:未开始 1:进行中 2:已完成 3:部分完成  -1:失败</p>
 * @method string getDesc() 获取<p>步骤运行状态描述</p>
 * @method void setDesc(string $Desc) 设置<p>步骤运行状态描述</p>
 * @method float getProgress() 获取<p>运行进度</p>
 * @method void setProgress(float $Progress) 设置<p>运行进度</p>
 * @method string getStarttime() 获取<p>结束时间</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setStarttime(string $Starttime) 设置<p>结束时间</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getEndtime() 获取<p>开始时间</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setEndtime(string $Endtime) 设置<p>开始时间</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method boolean getHadWoodDetail() 获取<p>是否有详情信息</p>
 * @method void setHadWoodDetail(boolean $HadWoodDetail) 设置<p>是否有详情信息</p>
 * @method integer getWoodJobId() 获取<p>Wood子流程Id</p>
 * @method void setWoodJobId(integer $WoodJobId) 设置<p>Wood子流程Id</p>
 * @method string getLanguageKey() 获取<p>多语言版本Key</p>
 * @method void setLanguageKey(string $LanguageKey) 设置<p>多语言版本Key</p>
 * @method string getFailedReason() 获取<p>如果stage失败，失败原因</p>
 * @method void setFailedReason(string $FailedReason) 设置<p>如果stage失败，失败原因</p>
 * @method string getTimeConsuming() 获取<p>步骤耗时</p>
 * @method void setTimeConsuming(string $TimeConsuming) 设置<p>步骤耗时</p>
 * @method integer getId() 获取<p>id，前端用</p>
 * @method void setId(integer $Id) 设置<p>id，前端用</p>
 * @method string getEndTime() 获取<p>开始时间</p>
 * @method void setEndTime(string $EndTime) 设置<p>开始时间</p>
 * @method string getStartTime() 获取<p>结束时间</p>
 * @method void setStartTime(string $StartTime) 设置<p>结束时间</p>
 */
class StageInfoDetail extends AbstractModel
{
    /**
     * @var string <p>步骤</p>
     */
    public $Stage;

    /**
     * @var string <p>步骤名</p>
     */
    public $Name;

    /**
     * @var boolean <p>是否展示</p>
     */
    public $IsShow;

    /**
     * @var boolean <p>是否子流程</p>
     */
    public $IsSubFlow;

    /**
     * @var string <p>子流程标签</p>
     */
    public $SubFlowFlag;

    /**
     * @var integer <p>步骤运行状态：0:未开始 1:进行中 2:已完成 3:部分完成  -1:失败</p>
     */
    public $Status;

    /**
     * @var string <p>步骤运行状态描述</p>
     */
    public $Desc;

    /**
     * @var float <p>运行进度</p>
     */
    public $Progress;

    /**
     * @var string <p>结束时间</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Starttime;

    /**
     * @var string <p>开始时间</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Endtime;

    /**
     * @var boolean <p>是否有详情信息</p>
     */
    public $HadWoodDetail;

    /**
     * @var integer <p>Wood子流程Id</p>
     */
    public $WoodJobId;

    /**
     * @var string <p>多语言版本Key</p>
     */
    public $LanguageKey;

    /**
     * @var string <p>如果stage失败，失败原因</p>
     */
    public $FailedReason;

    /**
     * @var string <p>步骤耗时</p>
     */
    public $TimeConsuming;

    /**
     * @var integer <p>id，前端用</p>
     */
    public $Id;

    /**
     * @var string <p>开始时间</p>
     */
    public $EndTime;

    /**
     * @var string <p>结束时间</p>
     */
    public $StartTime;

    /**
     * @param string $Stage <p>步骤</p>
     * @param string $Name <p>步骤名</p>
     * @param boolean $IsShow <p>是否展示</p>
     * @param boolean $IsSubFlow <p>是否子流程</p>
     * @param string $SubFlowFlag <p>子流程标签</p>
     * @param integer $Status <p>步骤运行状态：0:未开始 1:进行中 2:已完成 3:部分完成  -1:失败</p>
     * @param string $Desc <p>步骤运行状态描述</p>
     * @param float $Progress <p>运行进度</p>
     * @param string $Starttime <p>结束时间</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $Endtime <p>开始时间</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param boolean $HadWoodDetail <p>是否有详情信息</p>
     * @param integer $WoodJobId <p>Wood子流程Id</p>
     * @param string $LanguageKey <p>多语言版本Key</p>
     * @param string $FailedReason <p>如果stage失败，失败原因</p>
     * @param string $TimeConsuming <p>步骤耗时</p>
     * @param integer $Id <p>id，前端用</p>
     * @param string $EndTime <p>开始时间</p>
     * @param string $StartTime <p>结束时间</p>
     */
    function __construct()
    {

    }

    /**
     * For internal only. DO NOT USE IT.
     */
    public function deserialize($param)
    {
        if ($param === null) {
            return;
        }
        if (array_key_exists("Stage",$param) and $param["Stage"] !== null) {
            $this->Stage = $param["Stage"];
        }

        if (array_key_exists("Name",$param) and $param["Name"] !== null) {
            $this->Name = $param["Name"];
        }

        if (array_key_exists("IsShow",$param) and $param["IsShow"] !== null) {
            $this->IsShow = $param["IsShow"];
        }

        if (array_key_exists("IsSubFlow",$param) and $param["IsSubFlow"] !== null) {
            $this->IsSubFlow = $param["IsSubFlow"];
        }

        if (array_key_exists("SubFlowFlag",$param) and $param["SubFlowFlag"] !== null) {
            $this->SubFlowFlag = $param["SubFlowFlag"];
        }

        if (array_key_exists("Status",$param) and $param["Status"] !== null) {
            $this->Status = $param["Status"];
        }

        if (array_key_exists("Desc",$param) and $param["Desc"] !== null) {
            $this->Desc = $param["Desc"];
        }

        if (array_key_exists("Progress",$param) and $param["Progress"] !== null) {
            $this->Progress = $param["Progress"];
        }

        if (array_key_exists("Starttime",$param) and $param["Starttime"] !== null) {
            $this->Starttime = $param["Starttime"];
        }

        if (array_key_exists("Endtime",$param) and $param["Endtime"] !== null) {
            $this->Endtime = $param["Endtime"];
        }

        if (array_key_exists("HadWoodDetail",$param) and $param["HadWoodDetail"] !== null) {
            $this->HadWoodDetail = $param["HadWoodDetail"];
        }

        if (array_key_exists("WoodJobId",$param) and $param["WoodJobId"] !== null) {
            $this->WoodJobId = $param["WoodJobId"];
        }

        if (array_key_exists("LanguageKey",$param) and $param["LanguageKey"] !== null) {
            $this->LanguageKey = $param["LanguageKey"];
        }

        if (array_key_exists("FailedReason",$param) and $param["FailedReason"] !== null) {
            $this->FailedReason = $param["FailedReason"];
        }

        if (array_key_exists("TimeConsuming",$param) and $param["TimeConsuming"] !== null) {
            $this->TimeConsuming = $param["TimeConsuming"];
        }

        if (array_key_exists("Id",$param) and $param["Id"] !== null) {
            $this->Id = $param["Id"];
        }

        if (array_key_exists("EndTime",$param) and $param["EndTime"] !== null) {
            $this->EndTime = $param["EndTime"];
        }

        if (array_key_exists("StartTime",$param) and $param["StartTime"] !== null) {
            $this->StartTime = $param["StartTime"];
        }
    }
}
