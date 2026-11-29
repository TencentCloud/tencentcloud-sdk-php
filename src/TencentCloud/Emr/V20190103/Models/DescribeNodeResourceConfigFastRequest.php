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
 * DescribeNodeResourceConfigFast请求参数结构体
 *
 * @method string getInstanceId() 获取<p>集群实例Id</p>
 * @method void setInstanceId(string $InstanceId) 设置<p>集群实例Id</p>
 * @method string getResourceType() 获取<p>节点类型 CORE TASK ROUTER ALL</p>
 * @method void setResourceType(string $ResourceType) 设置<p>节点类型 CORE TASK ROUTER ALL</p>
 * @method integer getPayMode() 获取<p>计费类型</p>
 * @method void setPayMode(integer $PayMode) 设置<p>计费类型</p>
 * @method integer getZoneId() 获取<p>可用区ID</p>
 * @method void setZoneId(integer $ZoneId) 设置<p>可用区ID</p>
 * @method string getResourceBaseType() 获取<p>类型为ComputeResource和EMR以及默认，默认为EMR</p>
 * @method void setResourceBaseType(string $ResourceBaseType) 设置<p>类型为ComputeResource和EMR以及默认，默认为EMR</p>
 * @method string getComputeResourceId() 获取<p>计算资源id</p>
 * @method void setComputeResourceId(string $ComputeResourceId) 设置<p>计算资源id</p>
 * @method string getHardwareResourceType() 获取<p>硬件类型</p>
 * @method void setHardwareResourceType(string $HardwareResourceType) 设置<p>硬件类型</p>
 * @method string getNodeType() 获取<p>EMR资源节点类型</p><p>枚举值：</p><ul><li>common： 普通节点</li><li>native： 原生节点</li></ul>
 * @method void setNodeType(string $NodeType) 设置<p>EMR资源节点类型</p><p>枚举值：</p><ul><li>common： 普通节点</li><li>native： 原生节点</li></ul>
 */
class DescribeNodeResourceConfigFastRequest extends AbstractModel
{
    /**
     * @var string <p>集群实例Id</p>
     */
    public $InstanceId;

    /**
     * @var string <p>节点类型 CORE TASK ROUTER ALL</p>
     */
    public $ResourceType;

    /**
     * @var integer <p>计费类型</p>
     */
    public $PayMode;

    /**
     * @var integer <p>可用区ID</p>
     */
    public $ZoneId;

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
     * @param string $ResourceType <p>节点类型 CORE TASK ROUTER ALL</p>
     * @param integer $PayMode <p>计费类型</p>
     * @param integer $ZoneId <p>可用区ID</p>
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

        if (array_key_exists("PayMode",$param) and $param["PayMode"] !== null) {
            $this->PayMode = $param["PayMode"];
        }

        if (array_key_exists("ZoneId",$param) and $param["ZoneId"] !== null) {
            $this->ZoneId = $param["ZoneId"];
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
