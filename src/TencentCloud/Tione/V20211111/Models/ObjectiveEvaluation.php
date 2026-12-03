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
 * @method string getTaskId() 获取任务ID
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setTaskId(string $TaskId) 设置任务ID
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getName() 获取评测名称
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setName(string $Name) 设置评测名称
注意：此字段可能返回 null，表示取不到有效值。
 * @method float getProgress() 获取进度
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setProgress(float $Progress) 设置进度
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getStatus() 获取状态
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setStatus(string $Status) 设置状态
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getFailureReason() 获取 失败原因
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setFailureReason(string $FailureReason) 设置 失败原因
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getCreateTime() 获取创建时间
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setCreateTime(string $CreateTime) 设置创建时间
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getChargeType() 获取计费与资源
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setChargeType(string $ChargeType) 设置计费与资源
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getResourceGroupId() 获取计费与资源 
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setResourceGroupId(string $ResourceGroupId) 设置计费与资源 
注意：此字段可能返回 null，表示取不到有效值。
 * @method ResourceInfo getResources() 获取计费与资源 
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setResources(ResourceInfo $Resources) 设置计费与资源 
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getInstanceType() 获取资源类型
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setInstanceType(string $InstanceType) 设置资源类型
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getResourceGroupName() 获取资源组名称
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setResourceGroupName(string $ResourceGroupName) 设置资源组名称
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getFailureCode() 获取错误码
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setFailureCode(string $FailureCode) 设置错误码
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getBillingInfo() 获取计费信息
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setBillingInfo(string $BillingInfo) 设置计费信息
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getBusinessStatus() 获取计费状态
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setBusinessStatus(string $BusinessStatus) 设置计费状态
注意：此字段可能返回 null，表示取不到有效值。
 * @method array getModels() 获取评测的模型列表
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setModels(array $Models) 设置评测的模型列表
注意：此字段可能返回 null，表示取不到有效值。
 * @method array getDatasets() 获取评测集
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setDatasets(array $Datasets) 设置评测集
注意：此字段可能返回 null，表示取不到有效值。
 * @method array getEvaluationSuites() 获取评测的开源数据集
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setEvaluationSuites(array $EvaluationSuites) 设置评测的开源数据集
注意：此字段可能返回 null，表示取不到有效值。
 * @method array getTags() 获取标签
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setTags(array $Tags) 设置标签
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getResourceGroupSWType() 获取资源组类型
 * @method void setResourceGroupSWType(string $ResourceGroupSWType) 设置资源组类型
 * @method integer getDurationInSeconds() 获取已运行时长（秒）
 * @method void setDurationInSeconds(integer $DurationInSeconds) 设置已运行时长（秒）
 * @method string getDeployType() 获取部署类型
 * @method void setDeployType(string $DeployType) 设置部署类型
 * @method integer getInstancePerReplicas() 获取单副本下的实例数，仅在部署类型为DIST时生效，默认1
 * @method void setInstancePerReplicas(integer $InstancePerReplicas) 设置单副本下的实例数，仅在部署类型为DIST时生效，默认1
 * @method string getUin() 获取Uin
 * @method void setUin(string $Uin) 设置Uin
 * @method string getSubUin() 获取SubUin
 * @method void setSubUin(string $SubUin) 设置SubUin
 * @method string getSubUinName() 获取SubUinName
 * @method void setSubUinName(string $SubUinName) 设置SubUinName
 * @method string getRegion() 获取Region
 * @method void setRegion(string $Region) 设置Region
 * @method array getEvents() 获取评测进度详情
 * @method void setEvents(array $Events) 设置评测进度详情
 * @method string getInstanceTypeAlias() 获取后付费资源信息
 * @method void setInstanceTypeAlias(string $InstanceTypeAlias) 设置后付费资源信息
 * @method string getCreateSource() 获取TRAIN
 * @method void setCreateSource(string $CreateSource) 设置TRAIN
 * @method float getJudgingProgress() 获取评测进度
 * @method void setJudgingProgress(float $JudgingProgress) 设置评测进度
 * @method string getFirstCompletionTime() 获取模型第一个评测集完成的时间
 * @method void setFirstCompletionTime(string $FirstCompletionTime) 设置模型第一个评测集完成的时间
 * @method string getMode() 获取评测模式
 * @method void setMode(string $Mode) 设置评测模式
 * @method EvaluationResource getJobResource() 获取评测脚本资源
 * @method void setJobResource(EvaluationResource $JobResource) 设置评测脚本资源
 * @method EvaluationTemplate getEvaluationTemplate() 获取评测模板，当 Mode == EVALUATION_TEMPLATE 时返回
 * @method void setEvaluationTemplate(EvaluationTemplate $EvaluationTemplate) 设置评测模板，当 Mode == EVALUATION_TEMPLATE 时返回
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
class ObjectiveEvaluation extends AbstractModel
{
    /**
     * @var string 任务ID
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $TaskId;

    /**
     * @var string 评测名称
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Name;

    /**
     * @var float 进度
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Progress;

    /**
     * @var string 状态
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Status;

    /**
     * @var string  失败原因
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $FailureReason;

    /**
     * @var string 创建时间
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $CreateTime;

    /**
     * @var string 计费与资源
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $ChargeType;

    /**
     * @var string 计费与资源 
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $ResourceGroupId;

    /**
     * @var ResourceInfo 计费与资源 
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Resources;

    /**
     * @var string 资源类型
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $InstanceType;

    /**
     * @var string 资源组名称
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $ResourceGroupName;

    /**
     * @var string 错误码
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $FailureCode;

    /**
     * @var string 计费信息
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $BillingInfo;

    /**
     * @var string 计费状态
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $BusinessStatus;

    /**
     * @var array 评测的模型列表
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Models;

    /**
     * @var array 评测集
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Datasets;

    /**
     * @var array 评测的开源数据集
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $EvaluationSuites;

    /**
     * @var array 标签
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Tags;

    /**
     * @var string 资源组类型
     */
    public $ResourceGroupSWType;

    /**
     * @var integer 已运行时长（秒）
     */
    public $DurationInSeconds;

    /**
     * @var string 部署类型
     */
    public $DeployType;

    /**
     * @var integer 单副本下的实例数，仅在部署类型为DIST时生效，默认1
     */
    public $InstancePerReplicas;

    /**
     * @var string Uin
     */
    public $Uin;

    /**
     * @var string SubUin
     */
    public $SubUin;

    /**
     * @var string SubUinName
     */
    public $SubUinName;

    /**
     * @var string Region
     */
    public $Region;

    /**
     * @var array 评测进度详情
     */
    public $Events;

    /**
     * @var string 后付费资源信息
     */
    public $InstanceTypeAlias;

    /**
     * @var string TRAIN
     */
    public $CreateSource;

    /**
     * @var float 评测进度
     */
    public $JudgingProgress;

    /**
     * @var string 模型第一个评测集完成的时间
     */
    public $FirstCompletionTime;

    /**
     * @var string 评测模式
     */
    public $Mode;

    /**
     * @var EvaluationResource 评测脚本资源
     */
    public $JobResource;

    /**
     * @var EvaluationTemplate 评测模板，当 Mode == EVALUATION_TEMPLATE 时返回
     */
    public $EvaluationTemplate;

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
     * @param string $TaskId 任务ID
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $Name 评测名称
注意：此字段可能返回 null，表示取不到有效值。
     * @param float $Progress 进度
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $Status 状态
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $FailureReason  失败原因
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $CreateTime 创建时间
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $ChargeType 计费与资源
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $ResourceGroupId 计费与资源 
注意：此字段可能返回 null，表示取不到有效值。
     * @param ResourceInfo $Resources 计费与资源 
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $InstanceType 资源类型
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $ResourceGroupName 资源组名称
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $FailureCode 错误码
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $BillingInfo 计费信息
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $BusinessStatus 计费状态
注意：此字段可能返回 null，表示取不到有效值。
     * @param array $Models 评测的模型列表
注意：此字段可能返回 null，表示取不到有效值。
     * @param array $Datasets 评测集
注意：此字段可能返回 null，表示取不到有效值。
     * @param array $EvaluationSuites 评测的开源数据集
注意：此字段可能返回 null，表示取不到有效值。
     * @param array $Tags 标签
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $ResourceGroupSWType 资源组类型
     * @param integer $DurationInSeconds 已运行时长（秒）
     * @param string $DeployType 部署类型
     * @param integer $InstancePerReplicas 单副本下的实例数，仅在部署类型为DIST时生效，默认1
     * @param string $Uin Uin
     * @param string $SubUin SubUin
     * @param string $SubUinName SubUinName
     * @param string $Region Region
     * @param array $Events 评测进度详情
     * @param string $InstanceTypeAlias 后付费资源信息
     * @param string $CreateSource TRAIN
     * @param float $JudgingProgress 评测进度
     * @param string $FirstCompletionTime 模型第一个评测集完成的时间
     * @param string $Mode 评测模式
     * @param EvaluationResource $JobResource 评测脚本资源
     * @param EvaluationTemplate $EvaluationTemplate 评测模板，当 Mode == EVALUATION_TEMPLATE 时返回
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

        if (array_key_exists("EvaluationSuites",$param) and $param["EvaluationSuites"] !== null) {
            $this->EvaluationSuites = $param["EvaluationSuites"];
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

        if (array_key_exists("DurationInSeconds",$param) and $param["DurationInSeconds"] !== null) {
            $this->DurationInSeconds = $param["DurationInSeconds"];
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

        if (array_key_exists("Events",$param) and $param["Events"] !== null) {
            $this->Events = [];
            foreach ($param["Events"] as $key => $value){
                $obj = new ObjevalEvent();
                $obj->deserialize($value);
                array_push($this->Events, $obj);
            }
        }

        if (array_key_exists("InstanceTypeAlias",$param) and $param["InstanceTypeAlias"] !== null) {
            $this->InstanceTypeAlias = $param["InstanceTypeAlias"];
        }

        if (array_key_exists("CreateSource",$param) and $param["CreateSource"] !== null) {
            $this->CreateSource = $param["CreateSource"];
        }

        if (array_key_exists("JudgingProgress",$param) and $param["JudgingProgress"] !== null) {
            $this->JudgingProgress = $param["JudgingProgress"];
        }

        if (array_key_exists("FirstCompletionTime",$param) and $param["FirstCompletionTime"] !== null) {
            $this->FirstCompletionTime = $param["FirstCompletionTime"];
        }

        if (array_key_exists("Mode",$param) and $param["Mode"] !== null) {
            $this->Mode = $param["Mode"];
        }

        if (array_key_exists("JobResource",$param) and $param["JobResource"] !== null) {
            $this->JobResource = new EvaluationResource();
            $this->JobResource->deserialize($param["JobResource"]);
        }

        if (array_key_exists("EvaluationTemplate",$param) and $param["EvaluationTemplate"] !== null) {
            $this->EvaluationTemplate = new EvaluationTemplate();
            $this->EvaluationTemplate->deserialize($param["EvaluationTemplate"]);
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
