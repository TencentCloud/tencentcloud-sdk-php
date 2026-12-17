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
namespace TencentCloud\Nexa\V20260713\Models;
use TencentCloud\Common\AbstractModel;

/**
 * NTSSpec NTS 传输服务规格（ntsmaster + nts 组件）。  ntsmaster 固定 2 个节点；NodeCount 全部作为 nts 组件的节点数。 Cpu / Memory 两个组件共用同一份规格，与 ModifyInstanceNTSSpec 口径一致。
 *
 * @method boolean getEnable() 获取是否启用NTS传输服务
 * @method void setEnable(boolean $Enable) 设置是否启用NTS传输服务
 * @method integer getCpu() 获取CPU核数（ntsmaster 与 nts 组件共用）
 * @method void setCpu(integer $Cpu) 设置CPU核数（ntsmaster 与 nts 组件共用）
 * @method integer getMemory() 获取内存大小(GB)（ntsmaster 与 nts 组件共用）
 * @method void setMemory(integer $Memory) 设置内存大小(GB)（ntsmaster 与 nts 组件共用）
 * @method integer getNodeCount() 获取nts 组件节点数（ntsmaster 固定 2 节点）
 * @method void setNodeCount(integer $NodeCount) 设置nts 组件节点数（ntsmaster 固定 2 节点）
 * @method integer getDiskSize() 获取磁盘大小(GB)，不传时使用默认值
 * @method void setDiskSize(integer $DiskSize) 设置磁盘大小(GB)，不传时使用默认值
 */
class NTSSpec extends AbstractModel
{
    /**
     * @var boolean 是否启用NTS传输服务
     */
    public $Enable;

    /**
     * @var integer CPU核数（ntsmaster 与 nts 组件共用）
     */
    public $Cpu;

    /**
     * @var integer 内存大小(GB)（ntsmaster 与 nts 组件共用）
     */
    public $Memory;

    /**
     * @var integer nts 组件节点数（ntsmaster 固定 2 节点）
     */
    public $NodeCount;

    /**
     * @var integer 磁盘大小(GB)，不传时使用默认值
     */
    public $DiskSize;

    /**
     * @param boolean $Enable 是否启用NTS传输服务
     * @param integer $Cpu CPU核数（ntsmaster 与 nts 组件共用）
     * @param integer $Memory 内存大小(GB)（ntsmaster 与 nts 组件共用）
     * @param integer $NodeCount nts 组件节点数（ntsmaster 固定 2 节点）
     * @param integer $DiskSize 磁盘大小(GB)，不传时使用默认值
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
        if (array_key_exists("Enable",$param) and $param["Enable"] !== null) {
            $this->Enable = $param["Enable"];
        }

        if (array_key_exists("Cpu",$param) and $param["Cpu"] !== null) {
            $this->Cpu = $param["Cpu"];
        }

        if (array_key_exists("Memory",$param) and $param["Memory"] !== null) {
            $this->Memory = $param["Memory"];
        }

        if (array_key_exists("NodeCount",$param) and $param["NodeCount"] !== null) {
            $this->NodeCount = $param["NodeCount"];
        }

        if (array_key_exists("DiskSize",$param) and $param["DiskSize"] !== null) {
            $this->DiskSize = $param["DiskSize"];
        }
    }
}
