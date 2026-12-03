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
 * CreateObjectiveEvaluation请求参数结构体
 *
 * @method string getTiProjectId() 获取<p>TI工作空间ID</p><p>使用非默认空间必须填写工作空间ID，使用默认空间无需填写工作空间ID。</p>
 * @method void setTiProjectId(string $TiProjectId) 设置<p>TI工作空间ID</p><p>使用非默认空间必须填写工作空间ID，使用默认空间无需填写工作空间ID。</p>
 * @method string getName() 获取<p>名称</p>
 * @method void setName(string $Name) 设置<p>名称</p>
 * @method array getModels() 获取<p>模型配置</p>
 * @method void setModels(array $Models) 设置<p>模型配置</p>
 * @method string getDescription() 获取<p>描述</p>
 * @method void setDescription(string $Description) 设置<p>描述</p>
 * @method string getCreateSource() 获取<p>创建来源</p>
 * @method void setCreateSource(string $CreateSource) 设置<p>创建来源</p>
 * @method string getChargeType() 获取<p>计费</p>
 * @method void setChargeType(string $ChargeType) 设置<p>计费</p>
 * @method string getResourceGroupId() 获取<p>资源</p>
 * @method void setResourceGroupId(string $ResourceGroupId) 设置<p>资源</p>
 * @method ResourceInfo getResources() 获取<p>预付费资源</p>
 * @method void setResources(ResourceInfo $Resources) 设置<p>预付费资源</p>
 * @method string getInstanceType() 获取<p>资源类型</p>
 * @method void setInstanceType(string $InstanceType) 设置<p>资源类型</p>
 * @method string getResourceGroupName() 获取<p>资源组名称</p>
 * @method void setResourceGroupName(string $ResourceGroupName) 设置<p>资源组名称</p>
 * @method string getResourceGroupSWType() 获取<p>资源组类型</p>
 * @method void setResourceGroupSWType(string $ResourceGroupSWType) 设置<p>资源组类型</p>
 * @method string getDeployType() 获取<p>部署类型</p>
 * @method void setDeployType(string $DeployType) 设置<p>部署类型</p>
 * @method integer getInstancePerReplicas() 获取<p>单副本下的实例数，仅在部署类型为DIST时生效，默认1</p>
 * @method void setInstancePerReplicas(integer $InstancePerReplicas) 设置<p>单副本下的实例数，仅在部署类型为DIST时生效，默认1</p>
 * @method array getTags() 获取<p>标签</p>
 * @method void setTags(array $Tags) 设置<p>标签</p>
 * @method array getInputDatasets() 获取<p>评测集</p>
 * @method void setInputDatasets(array $InputDatasets) 设置<p>评测集</p>
 * @method string getInstanceTypeAlias() 获取<p>后付费资源信息</p>
 * @method void setInstanceTypeAlias(string $InstanceTypeAlias) 设置<p>后付费资源信息</p>
 * @method string getTaskId() 获取<p>草稿-&gt;任务需填写</p>
 * @method void setTaskId(string $TaskId) 设置<p>草稿-&gt;任务需填写</p>
 * @method string getMode() 获取<p>评测模式</p>
 * @method void setMode(string $Mode) 设置<p>评测模式</p>
 * @method EvaluationResource getJobResource() 获取<p>自定义评测模式评测集资源</p>
 * @method void setJobResource(EvaluationResource $JobResource) 设置<p>自定义评测模式评测集资源</p>
 * @method EvaluationTemplate getEvaluationTemplate() 获取<p>评测模板</p>
 * @method void setEvaluationTemplate(EvaluationTemplate $EvaluationTemplate) 设置<p>评测模板</p>
 * @method integer getRepetition() 获取<p>评测次数</p>
 * @method void setRepetition(integer $Repetition) 设置<p>评测次数</p>
 * @method ResourceSupplyAttribute getResourceSupplyAttribute() 获取<p>资源供应属性；SupplyType: TIDE 潮汐 / SPOT 竞价 / 空</p>
 * @method void setResourceSupplyAttribute(ResourceSupplyAttribute $ResourceSupplyAttribute) 设置<p>资源供应属性；SupplyType: TIDE 潮汐 / SPOT 竞价 / 空</p>
 */
class CreateObjectiveEvaluationRequest extends AbstractModel
{
    /**
     * @var string <p>TI工作空间ID</p><p>使用非默认空间必须填写工作空间ID，使用默认空间无需填写工作空间ID。</p>
     */
    public $TiProjectId;

    /**
     * @var string <p>名称</p>
     */
    public $Name;

    /**
     * @var array <p>模型配置</p>
     */
    public $Models;

    /**
     * @var string <p>描述</p>
     */
    public $Description;

    /**
     * @var string <p>创建来源</p>
     */
    public $CreateSource;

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
     * @var array <p>标签</p>
     */
    public $Tags;

    /**
     * @var array <p>评测集</p>
     */
    public $InputDatasets;

    /**
     * @var string <p>后付费资源信息</p>
     */
    public $InstanceTypeAlias;

    /**
     * @var string <p>草稿-&gt;任务需填写</p>
     */
    public $TaskId;

    /**
     * @var string <p>评测模式</p>
     */
    public $Mode;

    /**
     * @var EvaluationResource <p>自定义评测模式评测集资源</p>
     */
    public $JobResource;

    /**
     * @var EvaluationTemplate <p>评测模板</p>
     */
    public $EvaluationTemplate;

    /**
     * @var integer <p>评测次数</p>
     */
    public $Repetition;

    /**
     * @var ResourceSupplyAttribute <p>资源供应属性；SupplyType: TIDE 潮汐 / SPOT 竞价 / 空</p>
     */
    public $ResourceSupplyAttribute;

    /**
     * @param string $TiProjectId <p>TI工作空间ID</p><p>使用非默认空间必须填写工作空间ID，使用默认空间无需填写工作空间ID。</p>
     * @param string $Name <p>名称</p>
     * @param array $Models <p>模型配置</p>
     * @param string $Description <p>描述</p>
     * @param string $CreateSource <p>创建来源</p>
     * @param string $ChargeType <p>计费</p>
     * @param string $ResourceGroupId <p>资源</p>
     * @param ResourceInfo $Resources <p>预付费资源</p>
     * @param string $InstanceType <p>资源类型</p>
     * @param string $ResourceGroupName <p>资源组名称</p>
     * @param string $ResourceGroupSWType <p>资源组类型</p>
     * @param string $DeployType <p>部署类型</p>
     * @param integer $InstancePerReplicas <p>单副本下的实例数，仅在部署类型为DIST时生效，默认1</p>
     * @param array $Tags <p>标签</p>
     * @param array $InputDatasets <p>评测集</p>
     * @param string $InstanceTypeAlias <p>后付费资源信息</p>
     * @param string $TaskId <p>草稿-&gt;任务需填写</p>
     * @param string $Mode <p>评测模式</p>
     * @param EvaluationResource $JobResource <p>自定义评测模式评测集资源</p>
     * @param EvaluationTemplate $EvaluationTemplate <p>评测模板</p>
     * @param integer $Repetition <p>评测次数</p>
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
        if (array_key_exists("TiProjectId",$param) and $param["TiProjectId"] !== null) {
            $this->TiProjectId = $param["TiProjectId"];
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

        if (array_key_exists("CreateSource",$param) and $param["CreateSource"] !== null) {
            $this->CreateSource = $param["CreateSource"];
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

        if (array_key_exists("ResourceGroupSWType",$param) and $param["ResourceGroupSWType"] !== null) {
            $this->ResourceGroupSWType = $param["ResourceGroupSWType"];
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

        if (array_key_exists("InputDatasets",$param) and $param["InputDatasets"] !== null) {
            $this->InputDatasets = [];
            foreach ($param["InputDatasets"] as $key => $value){
                $obj = new SimpleCFSConfig();
                $obj->deserialize($value);
                array_push($this->InputDatasets, $obj);
            }
        }

        if (array_key_exists("InstanceTypeAlias",$param) and $param["InstanceTypeAlias"] !== null) {
            $this->InstanceTypeAlias = $param["InstanceTypeAlias"];
        }

        if (array_key_exists("TaskId",$param) and $param["TaskId"] !== null) {
            $this->TaskId = $param["TaskId"];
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

        if (array_key_exists("Repetition",$param) and $param["Repetition"] !== null) {
            $this->Repetition = $param["Repetition"];
        }

        if (array_key_exists("ResourceSupplyAttribute",$param) and $param["ResourceSupplyAttribute"] !== null) {
            $this->ResourceSupplyAttribute = new ResourceSupplyAttribute();
            $this->ResourceSupplyAttribute->deserialize($param["ResourceSupplyAttribute"]);
        }
    }
}
