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
 * 任务占用的资源信息
 *
 * @method integer getCpuNum() 获取<p>单节点 CPU 资源，单位：1/1000 核</p>
 * @method void setCpuNum(integer $CpuNum) 设置<p>单节点 CPU 资源，单位：1/1000 核</p>
 * @method integer getMemory() 获取<p>单节点内存资源，单位：1 MB</p>
 * @method void setMemory(integer $Memory) 设置<p>单节点内存资源，单位：1 MB</p>
 * @method integer getGpuNum() 获取<p>单节点 GPU 数量，单位：1/100 卡</p>
 * @method void setGpuNum(integer $GpuNum) 设置<p>单节点 GPU 数量，单位：1/100 卡</p>
 * @method string getGpuType() 获取<p>节点 GPU 类型</p>
 * @method void setGpuType(string $GpuType) 设置<p>节点 GPU 类型</p>
 * @method integer getInstanceCount() 获取<p>节点数量</p>
 * @method void setInstanceCount(integer $InstanceCount) 设置<p>节点数量</p>
 * @method boolean getEnableRDMA() 获取<p>是否开启 RDMA</p>
 * @method void setEnableRDMA(boolean $EnableRDMA) 设置<p>是否开启 RDMA</p>
 */
class TaskResourceInfo extends AbstractModel
{
    /**
     * @var integer <p>单节点 CPU 资源，单位：1/1000 核</p>
     */
    public $CpuNum;

    /**
     * @var integer <p>单节点内存资源，单位：1 MB</p>
     */
    public $Memory;

    /**
     * @var integer <p>单节点 GPU 数量，单位：1/100 卡</p>
     */
    public $GpuNum;

    /**
     * @var string <p>节点 GPU 类型</p>
     */
    public $GpuType;

    /**
     * @var integer <p>节点数量</p>
     */
    public $InstanceCount;

    /**
     * @var boolean <p>是否开启 RDMA</p>
     */
    public $EnableRDMA;

    /**
     * @param integer $CpuNum <p>单节点 CPU 资源，单位：1/1000 核</p>
     * @param integer $Memory <p>单节点内存资源，单位：1 MB</p>
     * @param integer $GpuNum <p>单节点 GPU 数量，单位：1/100 卡</p>
     * @param string $GpuType <p>节点 GPU 类型</p>
     * @param integer $InstanceCount <p>节点数量</p>
     * @param boolean $EnableRDMA <p>是否开启 RDMA</p>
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
        if (array_key_exists("CpuNum",$param) and $param["CpuNum"] !== null) {
            $this->CpuNum = $param["CpuNum"];
        }

        if (array_key_exists("Memory",$param) and $param["Memory"] !== null) {
            $this->Memory = $param["Memory"];
        }

        if (array_key_exists("GpuNum",$param) and $param["GpuNum"] !== null) {
            $this->GpuNum = $param["GpuNum"];
        }

        if (array_key_exists("GpuType",$param) and $param["GpuType"] !== null) {
            $this->GpuType = $param["GpuType"];
        }

        if (array_key_exists("InstanceCount",$param) and $param["InstanceCount"] !== null) {
            $this->InstanceCount = $param["InstanceCount"];
        }

        if (array_key_exists("EnableRDMA",$param) and $param["EnableRDMA"] !== null) {
            $this->EnableRDMA = $param["EnableRDMA"];
        }
    }
}
