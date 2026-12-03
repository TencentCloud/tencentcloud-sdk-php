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
 * Evaluation
 *
 * @method string getTaskId() 获取<p>任务ID</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setTaskId(string $TaskId) 设置<p>任务ID</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getName() 获取<p>评测名称</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setName(string $Name) 设置<p>评测名称</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method float getProgress() 获取<p>进度</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setProgress(float $Progress) 设置<p>进度</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getStatus() 获取<p>状态</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setStatus(string $Status) 设置<p>状态</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getFailureReason() 获取<p>失败原因</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setFailureReason(string $FailureReason) 设置<p>失败原因</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getCreateTime() 获取<p>创建时间</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setCreateTime(string $CreateTime) 设置<p>创建时间</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getChargeType() 获取<p>计费与资源</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setChargeType(string $ChargeType) 设置<p>计费与资源</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getResourceGroupId() 获取<p>计费与资源</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setResourceGroupId(string $ResourceGroupId) 设置<p>计费与资源</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method ResourceInfo getResources() 获取<p>计费与资源</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setResources(ResourceInfo $Resources) 设置<p>计费与资源</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getInstanceType() 获取<p>资源类型</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setInstanceType(string $InstanceType) 设置<p>资源类型</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getResourceGroupName() 获取<p>资源组名称</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setResourceGroupName(string $ResourceGroupName) 设置<p>资源组名称</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getFailureCode() 获取<p>错误码</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setFailureCode(string $FailureCode) 设置<p>错误码</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getBillingInfo() 获取<p>计费信息</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setBillingInfo(string $BillingInfo) 设置<p>计费信息</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getBusinessStatus() 获取<p>计费状态</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setBusinessStatus(string $BusinessStatus) 设置<p>计费状态</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method array getModels() 获取<p>评测的模型列表</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setModels(array $Models) 设置<p>评测的模型列表</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method array getDatasets() 获取<p>评测集</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setDatasets(array $Datasets) 设置<p>评测集</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method array getTags() 获取<p>标签</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setTags(array $Tags) 设置<p>标签</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getResourceGroupSWType() 获取<p>资源组类型</p>
 * @method void setResourceGroupSWType(string $ResourceGroupSWType) 设置<p>资源组类型</p>
 * @method string getDeployType() 获取<p>部署类型</p>
 * @method void setDeployType(string $DeployType) 设置<p>部署类型</p>
 * @method integer getInstancePerReplicas() 获取<p>单副本下的实例数，仅在部署类型为DIST时生效，默认1</p>
 * @method void setInstancePerReplicas(integer $InstancePerReplicas) 设置<p>单副本下的实例数，仅在部署类型为DIST时生效，默认1</p>
 * @method string getUin() 获取<p>Uin</p>
 * @method void setUin(string $Uin) 设置<p>Uin</p>
 * @method string getSubUin() 获取<p>SubUin</p>
 * @method void setSubUin(string $SubUin) 设置<p>SubUin</p>
 * @method string getSubUinName() 获取<p>SubUinName</p>
 * @method void setSubUinName(string $SubUinName) 设置<p>SubUinName</p>
 * @method string getRegion() 获取<p>Region</p>
 * @method void setRegion(string $Region) 设置<p>Region</p>
 * @method string getInstanceTypeAlias() 获取<p>后付费资源信息</p>
 * @method void setInstanceTypeAlias(string $InstanceTypeAlias) 设置<p>后付费资源信息</p>
 * @method integer getDurationInSeconds() 获取<p>已运行时长（秒）</p>
 * @method void setDurationInSeconds(integer $DurationInSeconds) 设置<p>已运行时长（秒）</p>
 * @method integer getRemainingDurationInSeconds() 获取<p>估算剩余时长<br>如果EndTime存在且不为空，则 DurationInSeconds := time.Now() - StartTime<br>否则为估算剩余时长</p>
 * @method void setRemainingDurationInSeconds(integer $RemainingDurationInSeconds) 设置<p>估算剩余时长<br>如果EndTime存在且不为空，则 DurationInSeconds := time.Now() - StartTime<br>否则为估算剩余时长</p>
 * @method array getEvents() 获取<p>评测进度详情</p>
 * @method void setEvents(array $Events) 设置<p>评测进度详情</p>
 * @method string getFirstCompletionTime() 获取<p>模型第一个评测集完成的时间</p>
 * @method void setFirstCompletionTime(string $FirstCompletionTime) 设置<p>模型第一个评测集完成的时间</p>
 * @method string getMainTaskId() 获取逻辑任务 ID；CAM / 标签资源 ID，规则与 TaskId 一致
 * @method void setMainTaskId(string $MainTaskId) 设置逻辑任务 ID；CAM / 标签资源 ID，规则与 TaskId 一致
 * @method integer getExecutionSeq() 获取逻辑任务内的执行序号，从 1 开始
 * @method void setExecutionSeq(integer $ExecutionSeq) 设置逻辑任务内的执行序号，从 1 开始
 * @method string getEndTime() 获取本次 execution 进入终态的时间，RFC3339；未终态时为空
 * @method void setEndTime(string $EndTime) 设置本次 execution 进入终态的时间，RFC3339；未终态时为空
 * @method boolean getIsLatest() 获取是否为该逻辑任务下最新 execution（冗余展示字段）
 * @method void setIsLatest(boolean $IsLatest) 设置是否为该逻辑任务下最新 execution（冗余展示字段）
 * @method array getExecutionRecords() 获取同逻辑任务下全部 execution 摘要；仅当列表请求 DetailLevel 为 RECORD_BRIEF 时返回，按 ExecutionSeq 降序（最新在前）
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setExecutionRecords(array $ExecutionRecords) 设置同逻辑任务下全部 execution 摘要；仅当列表请求 DetailLevel 为 RECORD_BRIEF 时返回，按 ExecutionSeq 降序（最新在前）
注意：此字段可能返回 null，表示取不到有效值。
 * @method ResourceSupplyAttribute getResourceSupplyAttribute() 获取<p>资源供应属性；SupplyType: TIDE 潮汐 / SPOT 竞价 / 空</p>
 * @method void setResourceSupplyAttribute(ResourceSupplyAttribute $ResourceSupplyAttribute) 设置<p>资源供应属性；SupplyType: TIDE 潮汐 / SPOT 竞价 / 空</p>
 * @method string getTiProjectId() 获取资源所属工作空间 ID，默认空间为 "0"
 * @method void setTiProjectId(string $TiProjectId) 设置资源所属工作空间 ID，默认空间为 "0"
 */
class SubjectiveEvaluation extends AbstractModel
{
    /**
     * @var string <p>任务ID</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $TaskId;

    /**
     * @var string <p>评测名称</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Name;

    /**
     * @var float <p>进度</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Progress;

    /**
     * @var string <p>状态</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Status;

    /**
     * @var string <p>失败原因</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $FailureReason;

    /**
     * @var string <p>创建时间</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $CreateTime;

    /**
     * @var string <p>计费与资源</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $ChargeType;

    /**
     * @var string <p>计费与资源</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $ResourceGroupId;

    /**
     * @var ResourceInfo <p>计费与资源</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Resources;

    /**
     * @var string <p>资源类型</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $InstanceType;

    /**
     * @var string <p>资源组名称</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $ResourceGroupName;

    /**
     * @var string <p>错误码</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $FailureCode;

    /**
     * @var string <p>计费信息</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $BillingInfo;

    /**
     * @var string <p>计费状态</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $BusinessStatus;

    /**
     * @var array <p>评测的模型列表</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Models;

    /**
     * @var array <p>评测集</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Datasets;

    /**
     * @var array <p>标签</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Tags;

    /**
     * @var string <p>资源组类型</p>
     */
    public $ResourceGroupSWType;

    /**
     * @var string <p>部署类型</p>
     */
    public $DeployType;

    /**
     * @var integer <p>单副本下的实例数，仅在部署类型为DIST时生效，默认1</p>
     */
    public $InstancePerReplicas;

    /**
     * @var string <p>Uin</p>
     */
    public $Uin;

    /**
     * @var string <p>SubUin</p>
     */
    public $SubUin;

    /**
     * @var string <p>SubUinName</p>
     */
    public $SubUinName;

    /**
     * @var string <p>Region</p>
     */
    public $Region;

    /**
     * @var string <p>后付费资源信息</p>
     */
    public $InstanceTypeAlias;

    /**
     * @var integer <p>已运行时长（秒）</p>
     */
    public $DurationInSeconds;

    /**
     * @var integer <p>估算剩余时长<br>如果EndTime存在且不为空，则 DurationInSeconds := time.Now() - StartTime<br>否则为估算剩余时长</p>
     */
    public $RemainingDurationInSeconds;

    /**
     * @var array <p>评测进度详情</p>
     */
    public $Events;

    /**
     * @var string <p>模型第一个评测集完成的时间</p>
     */
    public $FirstCompletionTime;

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
     * @var array 同逻辑任务下全部 execution 摘要；仅当列表请求 DetailLevel 为 RECORD_BRIEF 时返回，按 ExecutionSeq 降序（最新在前）
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $ExecutionRecords;

    /**
     * @var ResourceSupplyAttribute <p>资源供应属性；SupplyType: TIDE 潮汐 / SPOT 竞价 / 空</p>
     */
    public $ResourceSupplyAttribute;

    /**
     * @var string 资源所属工作空间 ID，默认空间为 "0"
     */
    public $TiProjectId;

    /**
     * @param string $TaskId <p>任务ID</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $Name <p>评测名称</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param float $Progress <p>进度</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $Status <p>状态</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $FailureReason <p>失败原因</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $CreateTime <p>创建时间</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $ChargeType <p>计费与资源</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $ResourceGroupId <p>计费与资源</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param ResourceInfo $Resources <p>计费与资源</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $InstanceType <p>资源类型</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $ResourceGroupName <p>资源组名称</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $FailureCode <p>错误码</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $BillingInfo <p>计费信息</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $BusinessStatus <p>计费状态</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param array $Models <p>评测的模型列表</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param array $Datasets <p>评测集</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param array $Tags <p>标签</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $ResourceGroupSWType <p>资源组类型</p>
     * @param string $DeployType <p>部署类型</p>
     * @param integer $InstancePerReplicas <p>单副本下的实例数，仅在部署类型为DIST时生效，默认1</p>
     * @param string $Uin <p>Uin</p>
     * @param string $SubUin <p>SubUin</p>
     * @param string $SubUinName <p>SubUinName</p>
     * @param string $Region <p>Region</p>
     * @param string $InstanceTypeAlias <p>后付费资源信息</p>
     * @param integer $DurationInSeconds <p>已运行时长（秒）</p>
     * @param integer $RemainingDurationInSeconds <p>估算剩余时长<br>如果EndTime存在且不为空，则 DurationInSeconds := time.Now() - StartTime<br>否则为估算剩余时长</p>
     * @param array $Events <p>评测进度详情</p>
     * @param string $FirstCompletionTime <p>模型第一个评测集完成的时间</p>
     * @param string $MainTaskId 逻辑任务 ID；CAM / 标签资源 ID，规则与 TaskId 一致
     * @param integer $ExecutionSeq 逻辑任务内的执行序号，从 1 开始
     * @param string $EndTime 本次 execution 进入终态的时间，RFC3339；未终态时为空
     * @param boolean $IsLatest 是否为该逻辑任务下最新 execution（冗余展示字段）
     * @param array $ExecutionRecords 同逻辑任务下全部 execution 摘要；仅当列表请求 DetailLevel 为 RECORD_BRIEF 时返回，按 ExecutionSeq 降序（最新在前）
注意：此字段可能返回 null，表示取不到有效值。
     * @param ResourceSupplyAttribute $ResourceSupplyAttribute <p>资源供应属性；SupplyType: TIDE 潮汐 / SPOT 竞价 / 空</p>
     * @param string $TiProjectId 资源所属工作空间 ID，默认空间为 "0"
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

        if (array_key_exists("Progress",$param) and $param["Progress"] !== null) {
            $this->Progress = $param["Progress"];
        }

        if (array_key_exists("Status",$param) and $param["Status"] !== null) {
            $this->Status = $param["Status"];
        }

        if (array_key_exists("FailureReason",$param) and $param["FailureReason"] !== null) {
            $this->FailureReason = $param["FailureReason"];
        }

        if (array_key_exists("CreateTime",$param) and $param["CreateTime"] !== null) {
            $this->CreateTime = $param["CreateTime"];
        }

        if (array_key_exists("ChargeType",$param) and $param["ChargeType"] !== null) {
            $this->ChargeType = $param["ChargeType"];
        }

        if (array_key_exists("ResourceGroupId",$param) and $param["ResourceGroupId"] !== null) {
            $this->ResourceGroupId = $param["ResourceGroupId"];
        }

        if (array_key_exists("Resources",$param) and $param["Resources"] !== null) {
            $this->Resources = new ResourceInfo();
            $this->Resources->deserialize($param["Resources"]);
        }

        if (array_key_exists("InstanceType",$param) and $param["InstanceType"] !== null) {
            $this->InstanceType = $param["InstanceType"];
        }

        if (array_key_exists("ResourceGroupName",$param) and $param["ResourceGroupName"] !== null) {
            $this->ResourceGroupName = $param["ResourceGroupName"];
        }

        if (array_key_exists("FailureCode",$param) and $param["FailureCode"] !== null) {
            $this->FailureCode = $param["FailureCode"];
        }

        if (array_key_exists("BillingInfo",$param) and $param["BillingInfo"] !== null) {
            $this->BillingInfo = $param["BillingInfo"];
        }

        if (array_key_exists("BusinessStatus",$param) and $param["BusinessStatus"] !== null) {
            $this->BusinessStatus = $param["BusinessStatus"];
        }

        if (array_key_exists("Models",$param) and $param["Models"] !== null) {
            $this->Models = [];
            foreach ($param["Models"] as $key => $value){
                $obj = new EvalModel();
                $obj->deserialize($value);
                array_push($this->Models, $obj);
            }
        }

        if (array_key_exists("Datasets",$param) and $param["Datasets"] !== null) {
            $this->Datasets = [];
            foreach ($param["Datasets"] as $key => $value){
                $obj = new SimpleCFSConfig();
                $obj->deserialize($value);
                array_push($this->Datasets, $obj);
            }
        }

        if (array_key_exists("Tags",$param) and $param["Tags"] !== null) {
            $this->Tags = [];
            foreach ($param["Tags"] as $key => $value){
                $obj = new Tag();
                $obj->deserialize($value);
                array_push($this->Tags, $obj);
            }
        }

        if (array_key_exists("ResourceGroupSWType",$param) and $param["ResourceGroupSWType"] !== null) {
            $this->ResourceGroupSWType = $param["ResourceGroupSWType"];
        }

        if (array_key_exists("DeployType",$param) and $param["DeployType"] !== null) {
            $this->DeployType = $param["DeployType"];
        }

        if (array_key_exists("InstancePerReplicas",$param) and $param["InstancePerReplicas"] !== null) {
            $this->InstancePerReplicas = $param["InstancePerReplicas"];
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

        if (array_key_exists("InstanceTypeAlias",$param) and $param["InstanceTypeAlias"] !== null) {
            $this->InstanceTypeAlias = $param["InstanceTypeAlias"];
        }

        if (array_key_exists("DurationInSeconds",$param) and $param["DurationInSeconds"] !== null) {
            $this->DurationInSeconds = $param["DurationInSeconds"];
        }

        if (array_key_exists("RemainingDurationInSeconds",$param) and $param["RemainingDurationInSeconds"] !== null) {
            $this->RemainingDurationInSeconds = $param["RemainingDurationInSeconds"];
        }

        if (array_key_exists("Events",$param) and $param["Events"] !== null) {
            $this->Events = [];
            foreach ($param["Events"] as $key => $value){
                $obj = new ObjevalEvent();
                $obj->deserialize($value);
                array_push($this->Events, $obj);
            }
        }

        if (array_key_exists("FirstCompletionTime",$param) and $param["FirstCompletionTime"] !== null) {
            $this->FirstCompletionTime = $param["FirstCompletionTime"];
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

        if (array_key_exists("ResourceSupplyAttribute",$param) and $param["ResourceSupplyAttribute"] !== null) {
            $this->ResourceSupplyAttribute = new ResourceSupplyAttribute();
            $this->ResourceSupplyAttribute->deserialize($param["ResourceSupplyAttribute"]);
        }

        if (array_key_exists("TiProjectId",$param) and $param["TiProjectId"] !== null) {
            $this->TiProjectId = $param["TiProjectId"];
        }
    }
}
