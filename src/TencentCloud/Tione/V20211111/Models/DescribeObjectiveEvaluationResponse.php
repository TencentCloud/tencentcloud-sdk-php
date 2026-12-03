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
 * DescribeObjectiveEvaluation返回参数结构体
 *
 * @method array getModels() 获取<p>模型</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setModels(array $Models) 设置<p>模型</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method array getDatasets() 获取<p>评测集</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setDatasets(array $Datasets) 设置<p>评测集</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getName() 获取<p>评测名称</p>
 * @method void setName(string $Name) 设置<p>评测名称</p>
 * @method string getStatus() 获取<p>状态</p>
 * @method void setStatus(string $Status) 设置<p>状态</p>
 * @method array getLogParams() 获取<p>日志查询参数</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setLogParams(array $LogParams) 设置<p>日志查询参数</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method array getTags() 获取<p>标签</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setTags(array $Tags) 设置<p>标签</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getDescription() 获取<p>描述</p>
 * @method void setDescription(string $Description) 设置<p>描述</p>
 * @method string getChargeType() 获取<p>计费</p>
 * @method void setChargeType(string $ChargeType) 设置<p>计费</p>
 * @method string getResourceGroupId() 获取<p>资源</p>
 * @method void setResourceGroupId(string $ResourceGroupId) 设置<p>资源</p>
 * @method ResourceInfo getResources() 获取<p>预付费资源</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setResources(ResourceInfo $Resources) 设置<p>预付费资源</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getInstanceType() 获取<p>资源类型</p>
 * @method void setInstanceType(string $InstanceType) 设置<p>资源类型</p>
 * @method string getResourceGroupName() 获取<p>资源组名称</p>
 * @method void setResourceGroupName(string $ResourceGroupName) 设置<p>资源组名称</p>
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
 * @method string getResourceGroupSWType() 获取<p>纳管类型信息</p>
 * @method void setResourceGroupSWType(string $ResourceGroupSWType) 设置<p>纳管类型信息</p>
 * @method string getCreateTime() 获取<p>创建时间，RFC3339</p>
 * @method void setCreateTime(string $CreateTime) 设置<p>创建时间，RFC3339</p>
 * @method string getInstanceTypeAlias() 获取<p>后付费资源信息</p>
 * @method void setInstanceTypeAlias(string $InstanceTypeAlias) 设置<p>后付费资源信息</p>
 * @method string getCreateSource() 获取<p>TRAIN</p>
 * @method void setCreateSource(string $CreateSource) 设置<p>TRAIN</p>
 * @method string getFunctionality() 获取<p>评测任务创建时的版本，决定评测任务可展示的内容</p>
 * @method void setFunctionality(string $Functionality) 设置<p>评测任务创建时的版本，决定评测任务可展示的内容</p>
 * @method array getDetailedStatuses() 获取<p>模型-评测集详细状态，同ObjevalEvent</p>
 * @method void setDetailedStatuses(array $DetailedStatuses) 设置<p>模型-评测集详细状态，同ObjevalEvent</p>
 * @method string getMode() 获取<p>评测模式</p>
 * @method void setMode(string $Mode) 设置<p>评测模式</p>
 * @method EvaluationResource getJobResource() 获取<p>评测脚本资源</p>
 * @method void setJobResource(EvaluationResource $JobResource) 设置<p>评测脚本资源</p>
 * @method EvaluationTemplate getEvaluationTemplate() 获取<p>评测模板</p>
 * @method void setEvaluationTemplate(EvaluationTemplate $EvaluationTemplate) 设置<p>评测模板</p>
 * @method string getMainTaskId() 获取逻辑任务 ID；CAM / 标签资源 ID，规则与 TaskId 一致
 * @method void setMainTaskId(string $MainTaskId) 设置逻辑任务 ID；CAM / 标签资源 ID，规则与 TaskId 一致
 * @method integer getExecutionSeq() 获取当前 execution 序号
 * @method void setExecutionSeq(integer $ExecutionSeq) 设置当前 execution 序号
 * @method string getEndTime() 获取当前 execution 进入终态的时间，RFC3339
 * @method void setEndTime(string $EndTime) 设置当前 execution 进入终态的时间，RFC3339
 * @method boolean getIsLatest() 获取当前 execution 是否为最新
 * @method void setIsLatest(boolean $IsLatest) 设置当前 execution 是否为最新
 * @method array getExecutionRecords() 获取同逻辑任务下全部 execution，按 ExecutionSeq 降序（最新在前），供详情页切换
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setExecutionRecords(array $ExecutionRecords) 设置同逻辑任务下全部 execution，按 ExecutionSeq 降序（最新在前），供详情页切换
注意：此字段可能返回 null，表示取不到有效值。
 * @method ResourceSupplyAttribute getResourceSupplyAttribute() 获取<p>资源供应属性；SupplyType: TIDE 潮汐 / SPOT 竞价 / 空</p>
 * @method void setResourceSupplyAttribute(ResourceSupplyAttribute $ResourceSupplyAttribute) 设置<p>资源供应属性；SupplyType: TIDE 潮汐 / SPOT 竞价 / 空</p>
 * @method string getRequestId() 获取唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 * @method void setRequestId(string $RequestId) 设置唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 */
class DescribeObjectiveEvaluationResponse extends AbstractModel
{
    /**
     * @var array <p>模型</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Models;

    /**
     * @var array <p>评测集</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Datasets;

    /**
     * @var string <p>评测名称</p>
     */
    public $Name;

    /**
     * @var string <p>状态</p>
     */
    public $Status;

    /**
     * @var array <p>日志查询参数</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $LogParams;

    /**
     * @var array <p>标签</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Tags;

    /**
     * @var string <p>描述</p>
     */
    public $Description;

    /**
     * @var string <p>计费</p>
     */
    public $ChargeType;

    /**
     * @var string <p>资源</p>
     */
    public $ResourceGroupId;

    /**
     * @var ResourceInfo <p>预付费资源</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Resources;

    /**
     * @var string <p>资源类型</p>
     */
    public $InstanceType;

    /**
     * @var string <p>资源组名称</p>
     */
    public $ResourceGroupName;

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
     * @var string <p>纳管类型信息</p>
     */
    public $ResourceGroupSWType;

    /**
     * @var string <p>创建时间，RFC3339</p>
     */
    public $CreateTime;

    /**
     * @var string <p>后付费资源信息</p>
     */
    public $InstanceTypeAlias;

    /**
     * @var string <p>TRAIN</p>
     */
    public $CreateSource;

    /**
     * @var string <p>评测任务创建时的版本，决定评测任务可展示的内容</p>
     */
    public $Functionality;

    /**
     * @var array <p>模型-评测集详细状态，同ObjevalEvent</p>
     */
    public $DetailedStatuses;

    /**
     * @var string <p>评测模式</p>
     */
    public $Mode;

    /**
     * @var EvaluationResource <p>评测脚本资源</p>
     */
    public $JobResource;

    /**
     * @var EvaluationTemplate <p>评测模板</p>
     */
    public $EvaluationTemplate;

    /**
     * @var string 逻辑任务 ID；CAM / 标签资源 ID，规则与 TaskId 一致
     */
    public $MainTaskId;

    /**
     * @var integer 当前 execution 序号
     */
    public $ExecutionSeq;

    /**
     * @var string 当前 execution 进入终态的时间，RFC3339
     */
    public $EndTime;

    /**
     * @var boolean 当前 execution 是否为最新
     */
    public $IsLatest;

    /**
     * @var array 同逻辑任务下全部 execution，按 ExecutionSeq 降序（最新在前），供详情页切换
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $ExecutionRecords;

    /**
     * @var ResourceSupplyAttribute <p>资源供应属性；SupplyType: TIDE 潮汐 / SPOT 竞价 / 空</p>
     */
    public $ResourceSupplyAttribute;

    /**
     * @var string 唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
     */
    public $RequestId;

    /**
     * @param array $Models <p>模型</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param array $Datasets <p>评测集</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $Name <p>评测名称</p>
     * @param string $Status <p>状态</p>
     * @param array $LogParams <p>日志查询参数</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param array $Tags <p>标签</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $Description <p>描述</p>
     * @param string $ChargeType <p>计费</p>
     * @param string $ResourceGroupId <p>资源</p>
     * @param ResourceInfo $Resources <p>预付费资源</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $InstanceType <p>资源类型</p>
     * @param string $ResourceGroupName <p>资源组名称</p>
     * @param string $DeployType <p>部署类型</p>
     * @param integer $InstancePerReplicas <p>单副本下的实例数，仅在部署类型为DIST时生效，默认1</p>
     * @param string $Uin <p>Uin</p>
     * @param string $SubUin <p>SubUin</p>
     * @param string $SubUinName <p>SubUinName</p>
     * @param string $Region <p>Region</p>
     * @param string $ResourceGroupSWType <p>纳管类型信息</p>
     * @param string $CreateTime <p>创建时间，RFC3339</p>
     * @param string $InstanceTypeAlias <p>后付费资源信息</p>
     * @param string $CreateSource <p>TRAIN</p>
     * @param string $Functionality <p>评测任务创建时的版本，决定评测任务可展示的内容</p>
     * @param array $DetailedStatuses <p>模型-评测集详细状态，同ObjevalEvent</p>
     * @param string $Mode <p>评测模式</p>
     * @param EvaluationResource $JobResource <p>评测脚本资源</p>
     * @param EvaluationTemplate $EvaluationTemplate <p>评测模板</p>
     * @param string $MainTaskId 逻辑任务 ID；CAM / 标签资源 ID，规则与 TaskId 一致
     * @param integer $ExecutionSeq 当前 execution 序号
     * @param string $EndTime 当前 execution 进入终态的时间，RFC3339
     * @param boolean $IsLatest 当前 execution 是否为最新
     * @param array $ExecutionRecords 同逻辑任务下全部 execution，按 ExecutionSeq 降序（最新在前），供详情页切换
注意：此字段可能返回 null，表示取不到有效值。
     * @param ResourceSupplyAttribute $ResourceSupplyAttribute <p>资源供应属性；SupplyType: TIDE 潮汐 / SPOT 竞价 / 空</p>
     * @param string $RequestId 唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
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

        if (array_key_exists("Name",$param) and $param["Name"] !== null) {
            $this->Name = $param["Name"];
        }

        if (array_key_exists("Status",$param) and $param["Status"] !== null) {
            $this->Status = $param["Status"];
        }

        if (array_key_exists("LogParams",$param) and $param["LogParams"] !== null) {
            $this->LogParams = [];
            foreach ($param["LogParams"] as $key => $value){
                $obj = new LogParam();
                $obj->deserialize($value);
                array_push($this->LogParams, $obj);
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

        if (array_key_exists("Description",$param) and $param["Description"] !== null) {
            $this->Description = $param["Description"];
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

        if (array_key_exists("ResourceGroupSWType",$param) and $param["ResourceGroupSWType"] !== null) {
            $this->ResourceGroupSWType = $param["ResourceGroupSWType"];
        }

        if (array_key_exists("CreateTime",$param) and $param["CreateTime"] !== null) {
            $this->CreateTime = $param["CreateTime"];
        }

        if (array_key_exists("InstanceTypeAlias",$param) and $param["InstanceTypeAlias"] !== null) {
            $this->InstanceTypeAlias = $param["InstanceTypeAlias"];
        }

        if (array_key_exists("CreateSource",$param) and $param["CreateSource"] !== null) {
            $this->CreateSource = $param["CreateSource"];
        }

        if (array_key_exists("Functionality",$param) and $param["Functionality"] !== null) {
            $this->Functionality = $param["Functionality"];
        }

        if (array_key_exists("DetailedStatuses",$param) and $param["DetailedStatuses"] !== null) {
            $this->DetailedStatuses = [];
            foreach ($param["DetailedStatuses"] as $key => $value){
                $obj = new EvaluationModelDetailedStatus();
                $obj->deserialize($value);
                array_push($this->DetailedStatuses, $obj);
            }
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

        if (array_key_exists("RequestId",$param) and $param["RequestId"] !== null) {
            $this->RequestId = $param["RequestId"];
        }
    }
}
