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
 * ModifySubjectiveEvaluation请求参数结构体
 *
 * @method string getTaskId() 获取任务ID
 * @method void setTaskId(string $TaskId) 设置任务ID
 * @method string getTiProjectId() 获取<p>TI工作空间ID</p><p>使用非默认空间必须填写工作空间ID，使用默认空间无需填写工作空间ID。</p>
 * @method void setTiProjectId(string $TiProjectId) 设置<p>TI工作空间ID</p><p>使用非默认空间必须填写工作空间ID，使用默认空间无需填写工作空间ID。</p>
 * @method string getName() 获取名称
 * @method void setName(string $Name) 设置名称
 * @method array getInputDatasets() 获取评测集
 * @method void setInputDatasets(array $InputDatasets) 设置评测集
 * @method array getModels() 获取模型配置
 * @method void setModels(array $Models) 设置模型配置
 * @method EvaluationOutput getOutput() 获取评测输出配置
 * @method void setOutput(EvaluationOutput $Output) 设置评测输出配置
 * @method string getDescription() 获取描述
 * @method void setDescription(string $Description) 设置描述
 * @method string getChargeType() 获取计费
 * @method void setChargeType(string $ChargeType) 设置计费
 * @method string getResourceGroupId() 获取资源
 * @method void setResourceGroupId(string $ResourceGroupId) 设置资源
 * @method ResourceInfo getResources() 获取预付费资源
 * @method void setResources(ResourceInfo $Resources) 设置预付费资源
 * @method string getInstanceType() 获取资源类型
 * @method void setInstanceType(string $InstanceType) 设置资源类型
 * @method string getResourceGroupName() 获取资源组名称
 * @method void setResourceGroupName(string $ResourceGroupName) 设置资源组名称
 * @method string getDeployType() 获取部署类型
 * @method void setDeployType(string $DeployType) 设置部署类型
 * @method integer getInstancePerReplicas() 获取单副本下的实例数，仅在部署类型为DIST时生效，默认1
 * @method void setInstancePerReplicas(integer $InstancePerReplicas) 设置单副本下的实例数，仅在部署类型为DIST时生效，默认1
 * @method array getTags() 获取标签
 * @method void setTags(array $Tags) 设置标签
 * @method string getInstanceTypeAlias() 获取后付费资源信息
 * @method void setInstanceTypeAlias(string $InstanceTypeAlias) 设置后付费资源信息
 * @method string getResourceGroupSWType() 获取资源组软件类型
 * @method void setResourceGroupSWType(string $ResourceGroupSWType) 设置资源组软件类型
 * @method ResourceSupplyAttribute getResourceSupplyAttribute() 获取<p>资源供应属性；SupplyType: TIDE 潮汐 / SPOT 竞价 / 空</p>
 * @method void setResourceSupplyAttribute(ResourceSupplyAttribute $ResourceSupplyAttribute) 设置<p>资源供应属性；SupplyType: TIDE 潮汐 / SPOT 竞价 / 空</p>
 */
class ModifySubjectiveEvaluationRequest extends AbstractModel
{
    /**
     * @var string 任务ID
     */
    public $TaskId;

    /**
     * @var string <p>TI工作空间ID</p><p>使用非默认空间必须填写工作空间ID，使用默认空间无需填写工作空间ID。</p>
     */
    public $TiProjectId;

    /**
     * @var string 名称
     */
    public $Name;

    /**
     * @var array 评测集
     */
    public $InputDatasets;

    /**
     * @var array 模型配置
     */
    public $Models;

    /**
     * @var EvaluationOutput 评测输出配置
     */
    public $Output;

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
     * @var array 标签
     */
    public $Tags;

    /**
     * @var string 后付费资源信息
     */
    public $InstanceTypeAlias;

    /**
     * @var string 资源组软件类型
     */
    public $ResourceGroupSWType;

    /**
     * @var ResourceSupplyAttribute <p>资源供应属性；SupplyType: TIDE 潮汐 / SPOT 竞价 / 空</p>
     */
    public $ResourceSupplyAttribute;

    /**
     * @param string $TaskId 任务ID
     * @param string $TiProjectId <p>TI工作空间ID</p><p>使用非默认空间必须填写工作空间ID，使用默认空间无需填写工作空间ID。</p>
     * @param string $Name 名称
     * @param array $InputDatasets 评测集
     * @param array $Models 模型配置
     * @param EvaluationOutput $Output 评测输出配置
     * @param string $Description 描述
     * @param string $ChargeType 计费
     * @param string $ResourceGroupId 资源
     * @param ResourceInfo $Resources 预付费资源
     * @param string $InstanceType 资源类型
     * @param string $ResourceGroupName 资源组名称
     * @param string $DeployType 部署类型
     * @param integer $InstancePerReplicas 单副本下的实例数，仅在部署类型为DIST时生效，默认1
     * @param array $Tags 标签
     * @param string $InstanceTypeAlias 后付费资源信息
     * @param string $ResourceGroupSWType 资源组软件类型
     * @param ResourceSupplyAttribute $ResourceSupplyAttribute <p>资源供应属性；SupplyType: TIDE 潮汐 / SPOT 竞价 / 空</p>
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

        if (array_key_exists("TiProjectId",$param) and $param["TiProjectId"] !== null) {
            $this->TiProjectId = $param["TiProjectId"];
        }

        if (array_key_exists("Name",$param) and $param["Name"] !== null) {
            $this->Name = $param["Name"];
        }

        if (array_key_exists("InputDatasets",$param) and $param["InputDatasets"] !== null) {
            $this->InputDatasets = [];
            foreach ($param["InputDatasets"] as $key => $value){
                $obj = new SimpleCFSConfig();
                $obj->deserialize($value);
                array_push($this->InputDatasets, $obj);
            }
        }

        if (array_key_exists("Models",$param) and $param["Models"] !== null) {
            $this->Models = [];
            foreach ($param["Models"] as $key => $value){
                $obj = new EvalModel();
                $obj->deserialize($value);
                array_push($this->Models, $obj);
            }
        }

        if (array_key_exists("Output",$param) and $param["Output"] !== null) {
            $this->Output = new EvaluationOutput();
            $this->Output->deserialize($param["Output"]);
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

        if (array_key_exists("Tags",$param) and $param["Tags"] !== null) {
            $this->Tags = [];
            foreach ($param["Tags"] as $key => $value){
                $obj = new Tag();
                $obj->deserialize($value);
                array_push($this->Tags, $obj);
            }
        }

        if (array_key_exists("InstanceTypeAlias",$param) and $param["InstanceTypeAlias"] !== null) {
            $this->InstanceTypeAlias = $param["InstanceTypeAlias"];
        }

        if (array_key_exists("ResourceGroupSWType",$param) and $param["ResourceGroupSWType"] !== null) {
            $this->ResourceGroupSWType = $param["ResourceGroupSWType"];
        }

        if (array_key_exists("ResourceSupplyAttribute",$param) and $param["ResourceSupplyAttribute"] !== null) {
            $this->ResourceSupplyAttribute = new ResourceSupplyAttribute();
            $this->ResourceSupplyAttribute->deserialize($param["ResourceSupplyAttribute"]);
        }
    }
}
