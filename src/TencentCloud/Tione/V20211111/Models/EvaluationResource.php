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
 * 评测资源结构体
 *
 * @method string getChargeType() 获取计费与资源
 * @method void setChargeType(string $ChargeType) 设置计费与资源
 * @method string getResourceGroupId() 获取计费与资源 
 * @method void setResourceGroupId(string $ResourceGroupId) 设置计费与资源 
 * @method string getResourceGroupName() 获取资源组名称
 * @method void setResourceGroupName(string $ResourceGroupName) 设置资源组名称
 * @method ResourceInfo getResources() 获取计费与资源 
 * @method void setResources(ResourceInfo $Resources) 设置计费与资源 
 * @method string getInstanceType() 获取资源类型
 * @method void setInstanceType(string $InstanceType) 设置资源类型
 * @method string getInstanceTypeAlias() 获取后付费资源信息
 * @method void setInstanceTypeAlias(string $InstanceTypeAlias) 设置后付费资源信息
 * @method integer getInstancePerReplicas() 获取单副本下的实例数，仅在部署类型为DIST时生效，默认1
 * @method void setInstancePerReplicas(integer $InstancePerReplicas) 设置单副本下的实例数，仅在部署类型为DIST时生效，默认1
 * @method string getDeployType() 获取部署类型
 * @method void setDeployType(string $DeployType) 设置部署类型
 * @method string getResourceGroupSWType() 获取资源组类型
 * @method void setResourceGroupSWType(string $ResourceGroupSWType) 设置资源组类型
 * @method ResourceSupplyAttribute getResourceSupplyAttribute() 获取<p>资源供应属性；SupplyType: TIDE 潮汐 / SPOT 竞价 / 空</p>
 * @method void setResourceSupplyAttribute(ResourceSupplyAttribute $ResourceSupplyAttribute) 设置<p>资源供应属性；SupplyType: TIDE 潮汐 / SPOT 竞价 / 空</p>
 */
class EvaluationResource extends AbstractModel
{
    /**
     * @var string 计费与资源
     */
    public $ChargeType;

    /**
     * @var string 计费与资源 
     */
    public $ResourceGroupId;

    /**
     * @var string 资源组名称
     */
    public $ResourceGroupName;

    /**
     * @var ResourceInfo 计费与资源 
     */
    public $Resources;

    /**
     * @var string 资源类型
     */
    public $InstanceType;

    /**
     * @var string 后付费资源信息
     */
    public $InstanceTypeAlias;

    /**
     * @var integer 单副本下的实例数，仅在部署类型为DIST时生效，默认1
     */
    public $InstancePerReplicas;

    /**
     * @var string 部署类型
     */
    public $DeployType;

    /**
     * @var string 资源组类型
     */
    public $ResourceGroupSWType;

    /**
     * @var ResourceSupplyAttribute <p>资源供应属性；SupplyType: TIDE 潮汐 / SPOT 竞价 / 空</p>
     */
    public $ResourceSupplyAttribute;

    /**
     * @param string $ChargeType 计费与资源
     * @param string $ResourceGroupId 计费与资源 
     * @param string $ResourceGroupName 资源组名称
     * @param ResourceInfo $Resources 计费与资源 
     * @param string $InstanceType 资源类型
     * @param string $InstanceTypeAlias 后付费资源信息
     * @param integer $InstancePerReplicas 单副本下的实例数，仅在部署类型为DIST时生效，默认1
     * @param string $DeployType 部署类型
     * @param string $ResourceGroupSWType 资源组类型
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
        if (array_key_exists("ChargeType",$param) and $param["ChargeType"] !== null) {
            $this->ChargeType = $param["ChargeType"];
        }

        if (array_key_exists("ResourceGroupId",$param) and $param["ResourceGroupId"] !== null) {
            $this->ResourceGroupId = $param["ResourceGroupId"];
        }

        if (array_key_exists("ResourceGroupName",$param) and $param["ResourceGroupName"] !== null) {
            $this->ResourceGroupName = $param["ResourceGroupName"];
        }

        if (array_key_exists("Resources",$param) and $param["Resources"] !== null) {
            $this->Resources = new ResourceInfo();
            $this->Resources->deserialize($param["Resources"]);
        }

        if (array_key_exists("InstanceType",$param) and $param["InstanceType"] !== null) {
            $this->InstanceType = $param["InstanceType"];
        }

        if (array_key_exists("InstanceTypeAlias",$param) and $param["InstanceTypeAlias"] !== null) {
            $this->InstanceTypeAlias = $param["InstanceTypeAlias"];
        }

        if (array_key_exists("InstancePerReplicas",$param) and $param["InstancePerReplicas"] !== null) {
            $this->InstancePerReplicas = $param["InstancePerReplicas"];
        }

        if (array_key_exists("DeployType",$param) and $param["DeployType"] !== null) {
            $this->DeployType = $param["DeployType"];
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
