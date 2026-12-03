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
 * DescribeSubjectiveEvaluation返回参数结构体
 *
 * @method array getModelProgress() 获取模型与标注、得分
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setModelProgress(array $ModelProgress) 设置模型与标注、得分
注意：此字段可能返回 null，表示取不到有效值。
 * @method array getDatasetAndResults() 获取评测集及其对应推理结果信息
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setDatasetAndResults(array $DatasetAndResults) 设置评测集及其对应推理结果信息
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getName() 获取评测名称
 * @method void setName(string $Name) 设置评测名称
 * @method string getStatus() 获取评测状态
 * @method void setStatus(string $Status) 设置评测状态
 * @method array getLogParams() 获取日志查询参数
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setLogParams(array $LogParams) 设置日志查询参数
注意：此字段可能返回 null，表示取不到有效值。
 * @method array getTags() 获取标签
 * @method void setTags(array $Tags) 设置标签
 * @method string getDescription() 获取描述
 * @method void setDescription(string $Description) 设置描述
 * @method string getChargeType() 获取计费
 * @method void setChargeType(string $ChargeType) 设置计费
 * @method string getResourceGroupId() 获取资源
 * @method void setResourceGroupId(string $ResourceGroupId) 设置资源
 * @method ResourceInfo getResources() 获取预付费资源
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setResources(ResourceInfo $Resources) 设置预付费资源
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getInstanceType() 获取资源类型
 * @method void setInstanceType(string $InstanceType) 设置资源类型
 * @method string getResourceGroupName() 获取资源组名称
 * @method void setResourceGroupName(string $ResourceGroupName) 设置资源组名称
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
 * @method array getModels() 获取模型
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setModels(array $Models) 设置模型
注意：此字段可能返回 null，表示取不到有效值。
 * @method array getDatasets() 获取评测集
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setDatasets(array $Datasets) 设置评测集
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getResourceGroupSWType() 获取纳管类型信息
 * @method void setResourceGroupSWType(string $ResourceGroupSWType) 设置纳管类型信息
 * @method string getCreateTime() 获取创建时间，RFC3339
 * @method void setCreateTime(string $CreateTime) 设置创建时间，RFC3339
 * @method string getInstanceTypeAlias() 获取后付费资源信息
 * @method void setInstanceTypeAlias(string $InstanceTypeAlias) 设置后付费资源信息
 * @method EvaluationOutput getOutput() 获取评测输出配置
 * @method void setOutput(EvaluationOutput $Output) 设置评测输出配置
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
class DescribeSubjectiveEvaluationResponse extends AbstractModel
{
    /**
     * @var array 模型与标注、得分
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $ModelProgress;

    /**
     * @var array 评测集及其对应推理结果信息
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $DatasetAndResults;

    /**
     * @var string 评测名称
     */
    public $Name;

    /**
     * @var string 评测状态
     */
    public $Status;

    /**
     * @var array 日志查询参数
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $LogParams;

    /**
     * @var array 标签
     */
    public $Tags;

    /**
     * @var string 描述
     */
    public $Description;

    /**
     * @var string 计费
     */
    public $ChargeType;

    /**
     * @var string 资源
     */
    public $ResourceGroupId;

    /**
     * @var ResourceInfo 预付费资源
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Resources;

    /**
     * @var string 资源类型
     */
    public $InstanceType;

    /**
     * @var string 资源组名称
     */
    public $ResourceGroupName;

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
     * @var array 模型
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Models;

    /**
     * @var array 评测集
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Datasets;

    /**
     * @var string 纳管类型信息
     */
    public $ResourceGroupSWType;

    /**
     * @var string 创建时间，RFC3339
     */
    public $CreateTime;

    /**
     * @var string 后付费资源信息
     */
    public $InstanceTypeAlias;

    /**
     * @var EvaluationOutput 评测输出配置
     */
    public $Output;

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
     * @param array $ModelProgress 模型与标注、得分
注意：此字段可能返回 null，表示取不到有效值。
     * @param array $DatasetAndResults 评测集及其对应推理结果信息
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $Name 评测名称
     * @param string $Status 评测状态
     * @param array $LogParams 日志查询参数
注意：此字段可能返回 null，表示取不到有效值。
     * @param array $Tags 标签
     * @param string $Description 描述
     * @param string $ChargeType 计费
     * @param string $ResourceGroupId 资源
     * @param ResourceInfo $Resources 预付费资源
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $InstanceType 资源类型
     * @param string $ResourceGroupName 资源组名称
     * @param string $DeployType 部署类型
     * @param integer $InstancePerReplicas 单副本下的实例数，仅在部署类型为DIST时生效，默认1
     * @param string $Uin Uin
     * @param string $SubUin SubUin
     * @param string $SubUinName SubUinName
     * @param string $Region Region
     * @param array $Models 模型
注意：此字段可能返回 null，表示取不到有效值。
     * @param array $Datasets 评测集
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $ResourceGroupSWType 纳管类型信息
     * @param string $CreateTime 创建时间，RFC3339
     * @param string $InstanceTypeAlias 后付费资源信息
     * @param EvaluationOutput $Output 评测输出配置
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
        if (array_key_exists("ModelProgress",$param) and $param["ModelProgress"] !== null) {
            $this->ModelProgress = [];
            foreach ($param["ModelProgress"] as $key => $value){
                $obj = new ModelProgress();
                $obj->deserialize($value);
                array_push($this->ModelProgress, $obj);
            }
        }

        if (array_key_exists("DatasetAndResults",$param) and $param["DatasetAndResults"] !== null) {
            $this->DatasetAndResults = [];
            foreach ($param["DatasetAndResults"] as $key => $value){
                $obj = new DatasetWithResults();
                $obj->deserialize($value);
                array_push($this->DatasetAndResults, $obj);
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

        if (array_key_exists("ResourceGroupSWType",$param) and $param["ResourceGroupSWType"] !== null) {
            $this->ResourceGroupSWType = $param["ResourceGroupSWType"];
        }

        if (array_key_exists("CreateTime",$param) and $param["CreateTime"] !== null) {
            $this->CreateTime = $param["CreateTime"];
        }

        if (array_key_exists("InstanceTypeAlias",$param) and $param["InstanceTypeAlias"] !== null) {
            $this->InstanceTypeAlias = $param["InstanceTypeAlias"];
        }

        if (array_key_exists("Output",$param) and $param["Output"] !== null) {
            $this->Output = new EvaluationOutput();
            $this->Output->deserialize($param["Output"]);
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
