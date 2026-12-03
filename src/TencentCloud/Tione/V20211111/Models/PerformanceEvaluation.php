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
namespace TencentCloud\Tione\V20211111\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 模型性能评测任务结构体
 *
 * @method string getTaskId() 获取<p>任务ID</p>
 * @method void setTaskId(string $TaskId) 设置<p>任务ID</p>
 * @method string getName() 获取<p>任务名称</p>
 * @method void setName(string $Name) 设置<p>任务名称</p>
 * @method array getModels() 获取<p>模型配置</p>
 * @method void setModels(array $Models) 设置<p>模型配置</p>
 * @method string getDescription() 获取<p>任务描述</p>
 * @method void setDescription(string $Description) 设置<p>任务描述</p>
 * @method array getPerformanceEvaluationConfigList() 获取<p>压测配置</p>
 * @method void setPerformanceEvaluationConfigList(array $PerformanceEvaluationConfigList) 设置<p>压测配置</p>
 * @method EvaluationResource getJobResource() 获取<p>任务资源</p>
 * @method void setJobResource(EvaluationResource $JobResource) 设置<p>任务资源</p>
 * @method string getEvaluationTemplateId() 获取<p>评测配置模版ID</p>
 * @method void setEvaluationTemplateId(string $EvaluationTemplateId) 设置<p>评测配置模版ID</p>
 * @method string getStatus() 获取<p>评测状态</p><p>枚举值：</p><ul><li>FAILED： 评测失败</li></ul>
 * @method void setStatus(string $Status) 设置<p>评测状态</p><p>枚举值：</p><ul><li>FAILED： 评测失败</li></ul>
 * @method integer getDurationInSeconds() 获取<p>运行时长</p><p>单位：秒</p>
 * @method void setDurationInSeconds(integer $DurationInSeconds) 设置<p>运行时长</p><p>单位：秒</p>
 * @method string getFailureReason() 获取<p>失败原因</p>
 * @method void setFailureReason(string $FailureReason) 设置<p>失败原因</p>
 * @method string getFailureCode() 获取<p>失败错误码</p>
 * @method void setFailureCode(string $FailureCode) 设置<p>失败错误码</p>
 * @method string getCreateTime() 获取<p>创建时间</p><p>参数格式：2026-04-23 12:23:10</p>
 * @method void setCreateTime(string $CreateTime) 设置<p>创建时间</p><p>参数格式：2026-04-23 12:23:10</p>
 * @method string getUpdateTime() 获取<p>更新时间</p><p>参数格式：2026-04-23 12:23:10</p>
 * @method void setUpdateTime(string $UpdateTime) 设置<p>更新时间</p><p>参数格式：2026-04-23 12:23:10</p>
 * @method array getEvents() 获取<p>评测事件详情</p>
 * @method void setEvents(array $Events) 设置<p>评测事件详情</p>
 * @method array getLogParams() 获取<p>日志查询参数</p>
 * @method void setLogParams(array $LogParams) 设置<p>日志查询参数</p>
 * @method string getUin() 获取<p>用户uin</p>
 * @method void setUin(string $Uin) 设置<p>用户uin</p>
 * @method string getSubUin() 获取<p>用户subuin</p>
 * @method void setSubUin(string $SubUin) 设置<p>用户subuin</p>
 * @method string getSubUinName() 获取<p>用户subuin名称</p>
 * @method void setSubUinName(string $SubUinName) 设置<p>用户subuin名称</p>
 * @method string getRegion() 获取<p>地域</p>
 * @method void setRegion(string $Region) 设置<p>地域</p>
 * @method string getMode() 获取<p>评测模式</p><p>枚举值：</p><ul><li>EVALUATION_TEMPLATE：  从评测模板创建</li></ul>
 * @method void setMode(string $Mode) 设置<p>评测模式</p><p>枚举值：</p><ul><li>EVALUATION_TEMPLATE：  从评测模板创建</li></ul>
 * @method string getBillingInfo() 获取<p>计费详情</p>
 * @method void setBillingInfo(string $BillingInfo) 设置<p>计费详情</p>
 * @method string getBusinessStatus() 获取<p>计费状态</p>
 * @method void setBusinessStatus(string $BusinessStatus) 设置<p>计费状态</p>
 * @method string getMainTaskId() 获取逻辑任务 ID；CAM / 标签资源 ID，规则与 TaskId 一致
 * @method void setMainTaskId(string $MainTaskId) 设置逻辑任务 ID；CAM / 标签资源 ID，规则与 TaskId 一致
 * @method integer getExecutionSeq() 获取逻辑任务内的执行序号，从 1 开始
 * @method void setExecutionSeq(integer $ExecutionSeq) 设置逻辑任务内的执行序号，从 1 开始
 * @method string getEndTime() 获取本次 execution 进入终态的时间，RFC3339；未终态时为空
 * @method void setEndTime(string $EndTime) 设置本次 execution 进入终态的时间，RFC3339；未终态时为空
 * @method boolean getIsLatest() 获取是否为该逻辑任务下最新 execution（冗余展示字段）
 * @method void setIsLatest(boolean $IsLatest) 设置是否为该逻辑任务下最新 execution（冗余展示字段）
 * @method array getExecutionRecords() 获取同逻辑任务下全部 execution 摘要；详情接口返回，列表仅当请求 DetailLevel 为 RECORD_BRIEF 时返回，按 ExecutionSeq 降序（最新在前）
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setExecutionRecords(array $ExecutionRecords) 设置同逻辑任务下全部 execution 摘要；详情接口返回，列表仅当请求 DetailLevel 为 RECORD_BRIEF 时返回，按 ExecutionSeq 降序（最新在前）
注意：此字段可能返回 null，表示取不到有效值。
 */
class PerformanceEvaluation extends AbstractModel
{
    /**
     * @var string <p>任务ID</p>
     */
    public $TaskId;

    /**
     * @var string <p>任务名称</p>
     */
    public $Name;

    /**
     * @var array <p>模型配置</p>
     */
    public $Models;

    /**
     * @var string <p>任务描述</p>
     */
    public $Description;

    /**
     * @var array <p>压测配置</p>
     */
    public $PerformanceEvaluationConfigList;

    /**
     * @var EvaluationResource <p>任务资源</p>
     */
    public $JobResource;

    /**
     * @var string <p>评测配置模版ID</p>
     */
    public $EvaluationTemplateId;

    /**
     * @var string <p>评测状态</p><p>枚举值：</p><ul><li>FAILED： 评测失败</li></ul>
     */
    public $Status;

    /**
     * @var integer <p>运行时长</p><p>单位：秒</p>
     */
    public $DurationInSeconds;

    /**
     * @var string <p>失败原因</p>
     */
    public $FailureReason;

    /**
     * @var string <p>失败错误码</p>
     */
    public $FailureCode;

    /**
     * @var string <p>创建时间</p><p>参数格式：2026-04-23 12:23:10</p>
     */
    public $CreateTime;

    /**
     * @var string <p>更新时间</p><p>参数格式：2026-04-23 12:23:10</p>
     */
    public $UpdateTime;

    /**
     * @var array <p>评测事件详情</p>
     */
    public $Events;

    /**
     * @var array <p>日志查询参数</p>
     */
    public $LogParams;

    /**
     * @var string <p>用户uin</p>
     */
    public $Uin;

    /**
     * @var string <p>用户subuin</p>
     */
    public $SubUin;

    /**
     * @var string <p>用户subuin名称</p>
     */
    public $SubUinName;

    /**
     * @var string <p>地域</p>
     */
    public $Region;

    /**
     * @var string <p>评测模式</p><p>枚举值：</p><ul><li>EVALUATION_TEMPLATE：  从评测模板创建</li></ul>
     */
    public $Mode;

    /**
     * @var string <p>计费详情</p>
     */
    public $BillingInfo;

    /**
     * @var string <p>计费状态</p>
     */
    public $BusinessStatus;

    /**
     * @var string 逻辑任务 ID；CAM / 标签资源 ID，规则与 TaskId 一致
     */
    public $MainTaskId;

    /**
     * @var integer 逻辑任务内的执行序号，从 1 开始
     */
    public $ExecutionSeq;

    /**
     * @var string 本次 execution 进入终态的时间，RFC3339；未终态时为空
     */
    public $EndTime;

    /**
     * @var boolean 是否为该逻辑任务下最新 execution（冗余展示字段）
     */
    public $IsLatest;

    /**
     * @var array 同逻辑任务下全部 execution 摘要；详情接口返回，列表仅当请求 DetailLevel 为 RECORD_BRIEF 时返回，按 ExecutionSeq 降序（最新在前）
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $ExecutionRecords;

    /**
     * @param string $TaskId <p>任务ID</p>
     * @param string $Name <p>任务名称</p>
     * @param array $Models <p>模型配置</p>
     * @param string $Description <p>任务描述</p>
     * @param array $PerformanceEvaluationConfigList <p>压测配置</p>
     * @param EvaluationResource $JobResource <p>任务资源</p>
     * @param string $EvaluationTemplateId <p>评测配置模版ID</p>
     * @param string $Status <p>评测状态</p><p>枚举值：</p><ul><li>FAILED： 评测失败</li></ul>
     * @param integer $DurationInSeconds <p>运行时长</p><p>单位：秒</p>
     * @param string $FailureReason <p>失败原因</p>
     * @param string $FailureCode <p>失败错误码</p>
     * @param string $CreateTime <p>创建时间</p><p>参数格式：2026-04-23 12:23:10</p>
     * @param string $UpdateTime <p>更新时间</p><p>参数格式：2026-04-23 12:23:10</p>
     * @param array $Events <p>评测事件详情</p>
     * @param array $LogParams <p>日志查询参数</p>
     * @param string $Uin <p>用户uin</p>
     * @param string $SubUin <p>用户subuin</p>
     * @param string $SubUinName <p>用户subuin名称</p>
     * @param string $Region <p>地域</p>
     * @param string $Mode <p>评测模式</p><p>枚举值：</p><ul><li>EVALUATION_TEMPLATE：  从评测模板创建</li></ul>
     * @param string $BillingInfo <p>计费详情</p>
     * @param string $BusinessStatus <p>计费状态</p>
     * @param string $MainTaskId 逻辑任务 ID；CAM / 标签资源 ID，规则与 TaskId 一致
     * @param integer $ExecutionSeq 逻辑任务内的执行序号，从 1 开始
     * @param string $EndTime 本次 execution 进入终态的时间，RFC3339；未终态时为空
     * @param boolean $IsLatest 是否为该逻辑任务下最新 execution（冗余展示字段）
     * @param array $ExecutionRecords 同逻辑任务下全部 execution 摘要；详情接口返回，列表仅当请求 DetailLevel 为 RECORD_BRIEF 时返回，按 ExecutionSeq 降序（最新在前）
注意：此字段可能返回 null，表示取不到有效值。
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
        if (array_key_exists("TaskId",$param) and $param["TaskId"] !== null) {
            $this->TaskId = $param["TaskId"];
        }

        if (array_key_exists("Name",$param) and $param["Name"] !== null) {
            $this->Name = $param["Name"];
        }

        if (array_key_exists("Models",$param) and $param["Models"] !== null) {
            $this->Models = [];
            foreach ($param["Models"] as $key => $value){
                $obj = new EvalModel();
                $obj->deserialize($value);
                array_push($this->Models, $obj);
            }
        }

        if (array_key_exists("Description",$param) and $param["Description"] !== null) {
            $this->Description = $param["Description"];
        }

        if (array_key_exists("PerformanceEvaluationConfigList",$param) and $param["PerformanceEvaluationConfigList"] !== null) {
            $this->PerformanceEvaluationConfigList = [];
            foreach ($param["PerformanceEvaluationConfigList"] as $key => $value){
                $obj = new PerformanceEvaluationConfig();
                $obj->deserialize($value);
                array_push($this->PerformanceEvaluationConfigList, $obj);
            }
        }

        if (array_key_exists("JobResource",$param) and $param["JobResource"] !== null) {
            $this->JobResource = new EvaluationResource();
            $this->JobResource->deserialize($param["JobResource"]);
        }

        if (array_key_exists("EvaluationTemplateId",$param) and $param["EvaluationTemplateId"] !== null) {
            $this->EvaluationTemplateId = $param["EvaluationTemplateId"];
        }

        if (array_key_exists("Status",$param) and $param["Status"] !== null) {
            $this->Status = $param["Status"];
        }

        if (array_key_exists("DurationInSeconds",$param) and $param["DurationInSeconds"] !== null) {
            $this->DurationInSeconds = $param["DurationInSeconds"];
        }

        if (array_key_exists("FailureReason",$param) and $param["FailureReason"] !== null) {
            $this->FailureReason = $param["FailureReason"];
        }

        if (array_key_exists("FailureCode",$param) and $param["FailureCode"] !== null) {
            $this->FailureCode = $param["FailureCode"];
        }

        if (array_key_exists("CreateTime",$param) and $param["CreateTime"] !== null) {
            $this->CreateTime = $param["CreateTime"];
        }

        if (array_key_exists("UpdateTime",$param) and $param["UpdateTime"] !== null) {
            $this->UpdateTime = $param["UpdateTime"];
        }

        if (array_key_exists("Events",$param) and $param["Events"] !== null) {
            $this->Events = [];
            foreach ($param["Events"] as $key => $value){
                $obj = new ObjevalEvent();
                $obj->deserialize($value);
                array_push($this->Events, $obj);
            }
        }

        if (array_key_exists("LogParams",$param) and $param["LogParams"] !== null) {
            $this->LogParams = [];
            foreach ($param["LogParams"] as $key => $value){
                $obj = new LogParam();
                $obj->deserialize($value);
                array_push($this->LogParams, $obj);
            }
        }

        if (array_key_exists("Uin",$param) and $param["Uin"] !== null) {
            $this->Uin = $param["Uin"];
        }

        if (array_key_exists("SubUin",$param) and $param["SubUin"] !== null) {
            $this->SubUin = $param["SubUin"];
        }

        if (array_key_exists("SubUinName",$param) and $param["SubUinName"] !== null) {
            $this->SubUinName = $param["SubUinName"];
        }

        if (array_key_exists("Region",$param) and $param["Region"] !== null) {
            $this->Region = $param["Region"];
        }

        if (array_key_exists("Mode",$param) and $param["Mode"] !== null) {
            $this->Mode = $param["Mode"];
        }

        if (array_key_exists("BillingInfo",$param) and $param["BillingInfo"] !== null) {
            $this->BillingInfo = $param["BillingInfo"];
        }

        if (array_key_exists("BusinessStatus",$param) and $param["BusinessStatus"] !== null) {
            $this->BusinessStatus = $param["BusinessStatus"];
        }

        if (array_key_exists("MainTaskId",$param) and $param["MainTaskId"] !== null) {
            $this->MainTaskId = $param["MainTaskId"];
        }

        if (array_key_exists("ExecutionSeq",$param) and $param["ExecutionSeq"] !== null) {
            $this->ExecutionSeq = $param["ExecutionSeq"];
        }

        if (array_key_exists("EndTime",$param) and $param["EndTime"] !== null) {
            $this->EndTime = $param["EndTime"];
        }

        if (array_key_exists("IsLatest",$param) and $param["IsLatest"] !== null) {
            $this->IsLatest = $param["IsLatest"];
        }

        if (array_key_exists("ExecutionRecords",$param) and $param["ExecutionRecords"] !== null) {
            $this->ExecutionRecords = [];
            foreach ($param["ExecutionRecords"] as $key => $value){
                $obj = new ExecutionRecord();
                $obj->deserialize($value);
                array_push($this->ExecutionRecords, $obj);
            }
        }
    }
}
