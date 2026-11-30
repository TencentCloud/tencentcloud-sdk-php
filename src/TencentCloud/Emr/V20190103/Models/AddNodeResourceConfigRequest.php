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
 * AddNodeResourceConfig请求参数结构体
 *
 * @method string getInstanceId() 获取<p>集群实例Id</p>
 * @method void setInstanceId(string $InstanceId) 设置<p>集群实例Id</p>
 * @method string getResourceType() 获取<p>节点类型 CORE TASK ROUTER</p>
 * @method void setResourceType(string $ResourceType) 设置<p>节点类型 CORE TASK ROUTER</p>
 * @method Resource getResourceConfig() 获取<p>资源详情</p>
 * @method void setResourceConfig(Resource $ResourceConfig) 设置<p>资源详情</p>
 * @method integer getPayMode() 获取<p>付费模式</p>
 * @method void setPayMode(integer $PayMode) 设置<p>付费模式</p>
 * @method string getIsDefault() 获取<p>是否默认配置,DEFAULT,BACKUP,不填默认不是默认配置</p>
 * @method void setIsDefault(string $IsDefault) 设置<p>是否默认配置,DEFAULT,BACKUP,不填默认不是默认配置</p>
 * @method integer getZoneId() 获取<p>地域ID</p>
 * @method void setZoneId(integer $ZoneId) 设置<p>地域ID</p>
 * @method array getMultipleResourceConfig() 获取<p>添加多个规格时，第1个规格详情在ResourceConfig参数，第2-n个在MultipleResourceConfig参数</p>
 * @method void setMultipleResourceConfig(array $MultipleResourceConfig) 设置<p>添加多个规格时，第1个规格详情在ResourceConfig参数，第2-n个在MultipleResourceConfig参数</p>
 * @method string getResourceBaseType() 获取<p>类型为ComputeResource和EMR以及默认，默认为EMR</p>
 * @method void setResourceBaseType(string $ResourceBaseType) 设置<p>类型为ComputeResource和EMR以及默认，默认为EMR</p>
 * @method string getComputeResourceId() 获取<p>计算资源id</p>
 * @method void setComputeResourceId(string $ComputeResourceId) 设置<p>计算资源id</p>
 * @method string getHardwareResourceType() 获取<p>硬件类型</p>
 * @method void setHardwareResourceType(string $HardwareResourceType) 设置<p>硬件类型</p>
 * @method string getNodeType() 获取<p>EMR资源节点类型</p><p>枚举值：</p><ul><li>common： 普通节点</li><li>native： 原生节点</li></ul>
 * @method void setNodeType(string $NodeType) 设置<p>EMR资源节点类型</p><p>枚举值：</p><ul><li>common： 普通节点</li><li>native： 原生节点</li></ul>
 */
class AddNodeResourceConfigRequest extends AbstractModel
{
    /**
     * @var string <p>集群实例Id</p>
     */
    public $InstanceId;

    /**
     * @var string <p>节点类型 CORE TASK ROUTER</p>
     */
    public $ResourceType;

    /**
     * @var Resource <p>资源详情</p>
     */
    public $ResourceConfig;

    /**
     * @var integer <p>付费模式</p>
     */
    public $PayMode;

    /**
     * @var string <p>是否默认配置,DEFAULT,BACKUP,不填默认不是默认配置</p>
     */
    public $IsDefault;

    /**
     * @var integer <p>地域ID</p>
     */
    public $ZoneId;

    /**
     * @var array <p>添加多个规格时，第1个规格详情在ResourceConfig参数，第2-n个在MultipleResourceConfig参数</p>
     */
    public $MultipleResourceConfig;

    /**
     * @var string <p>类型为ComputeResource和EMR以及默认，默认为EMR</p>
     */
    public $ResourceBaseType;

    /**
     * @var string <p>计算资源id</p>
     */
    public $ComputeResourceId;

    /**
     * @var string <p>硬件类型</p>
     */
    public $HardwareResourceType;

    /**
     * @var string <p>EMR资源节点类型</p><p>枚举值：</p><ul><li>common： 普通节点</li><li>native： 原生节点</li></ul>
     */
    public $NodeType;

    /**
     * @param string $InstanceId <p>集群实例Id</p>
     * @param string $ResourceType <p>节点类型 CORE TASK ROUTER</p>
     * @param Resource $ResourceConfig <p>资源详情</p>
     * @param integer $PayMode <p>付费模式</p>
     * @param string $IsDefault <p>是否默认配置,DEFAULT,BACKUP,不填默认不是默认配置</p>
     * @param integer $ZoneId <p>地域ID</p>
     * @param array $MultipleResourceConfig <p>添加多个规格时，第1个规格详情在ResourceConfig参数，第2-n个在MultipleResourceConfig参数</p>
     * @param string $ResourceBaseType <p>类型为ComputeResource和EMR以及默认，默认为EMR</p>
     * @param string $ComputeResourceId <p>计算资源id</p>
     * @param string $HardwareResourceType <p>硬件类型</p>
     * @param string $NodeType <p>EMR资源节点类型</p><p>枚举值：</p><ul><li>common： 普通节点</li><li>native： 原生节点</li></ul>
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
        if (array_key_exists("InstanceId",$param) and $param["InstanceId"] !== null) {
            $this->InstanceId = $param["InstanceId"];
        }

        if (array_key_exists("ResourceType",$param) and $param["ResourceType"] !== null) {
            $this->ResourceType = $param["ResourceType"];
        }

        if (array_key_exists("ResourceConfig",$param) and $param["ResourceConfig"] !== null) {
            $this->ResourceConfig = new Resource();
            $this->ResourceConfig->deserialize($param["ResourceConfig"]);
        }

        if (array_key_exists("PayMode",$param) and $param["PayMode"] !== null) {
            $this->PayMode = $param["PayMode"];
        }

        if (array_key_exists("IsDefault",$param) and $param["IsDefault"] !== null) {
            $this->IsDefault = $param["IsDefault"];
        }

        if (array_key_exists("ZoneId",$param) and $param["ZoneId"] !== null) {
            $this->ZoneId = $param["ZoneId"];
        }

        if (array_key_exists("MultipleResourceConfig",$param) and $param["MultipleResourceConfig"] !== null) {
            $this->MultipleResourceConfig = [];
            foreach ($param["MultipleResourceConfig"] as $key => $value){
                $obj = new Resource();
                $obj->deserialize($value);
                array_push($this->MultipleResourceConfig, $obj);
            }
        }

        if (array_key_exists("ResourceBaseType",$param) and $param["ResourceBaseType"] !== null) {
            $this->ResourceBaseType = $param["ResourceBaseType"];
        }

        if (array_key_exists("ComputeResourceId",$param) and $param["ComputeResourceId"] !== null) {
            $this->ComputeResourceId = $param["ComputeResourceId"];
        }

        if (array_key_exists("HardwareResourceType",$param) and $param["HardwareResourceType"] !== null) {
            $this->HardwareResourceType = $param["HardwareResourceType"];
        }

        if (array_key_exists("NodeType",$param) and $param["NodeType"] !== null) {
            $this->NodeType = $param["NodeType"];
        }
    }
}
