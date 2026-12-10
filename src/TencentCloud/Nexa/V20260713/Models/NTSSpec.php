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
 * <p>NTSSpec NTS 传输服务规格（ntsmaster + nts 组件）。传入本结构即视为启用 NTS；ntsmaster 固定 2 个节点，NodeCount 全部作为 nts 组件的节点数；Cpu 与 Memory 两个组件共用同一份规格，与 ModifyInstanceNTSSpec 口径一致。</p>
 *
 * @method boolean getEnable() 获取<p>是否启用 NTS 传输服务。注意：创建流程按 NTS 结构是否存在判断，传入本结构即启用，本字段当前不参与判断。</p>
 * @method void setEnable(boolean $Enable) 设置<p>是否启用 NTS 传输服务。注意：创建流程按 NTS 结构是否存在判断，传入本结构即启用，本字段当前不参与判断。</p>
 * @method integer getCpu() 获取<p>ntsmaster 与 nts 组件共用的 CPU 核数，单位：核。</p>
 * @method void setCpu(integer $Cpu) 设置<p>ntsmaster 与 nts 组件共用的 CPU 核数，单位：核。</p>
 * @method integer getMemory() 获取<p>ntsmaster 与 nts 组件共用的内存大小，单位：GB。</p>
 * @method void setMemory(integer $Memory) 设置<p>ntsmaster 与 nts 组件共用的内存大小，单位：GB。</p>
 * @method integer getNodeCount() 获取<p>nts 组件的节点数，单位：个；ntsmaster 固定 2 节点，由系统分配，不占用本字段。</p>
 * @method void setNodeCount(integer $NodeCount) 设置<p>nts 组件的节点数，单位：个；ntsmaster 固定 2 节点，由系统分配，不占用本字段。</p>
 * @method integer getDiskSize() 获取<p>各 NTS 组件的磁盘容量，单位：GB；不传时使用默认值 20GB。NTS 挂盘只存日志，盘型固定为 CLOUD_SSD，不对外提供。</p>
 * @method void setDiskSize(integer $DiskSize) 设置<p>各 NTS 组件的磁盘容量，单位：GB；不传时使用默认值 20GB。NTS 挂盘只存日志，盘型固定为 CLOUD_SSD，不对外提供。</p>
 */
class NTSSpec extends AbstractModel
{
    /**
     * @var boolean <p>是否启用 NTS 传输服务。注意：创建流程按 NTS 结构是否存在判断，传入本结构即启用，本字段当前不参与判断。</p>
     */
    public $Enable;

    /**
     * @var integer <p>ntsmaster 与 nts 组件共用的 CPU 核数，单位：核。</p>
     */
    public $Cpu;

    /**
     * @var integer <p>ntsmaster 与 nts 组件共用的内存大小，单位：GB。</p>
     */
    public $Memory;

    /**
     * @var integer <p>nts 组件的节点数，单位：个；ntsmaster 固定 2 节点，由系统分配，不占用本字段。</p>
     */
    public $NodeCount;

    /**
     * @var integer <p>各 NTS 组件的磁盘容量，单位：GB；不传时使用默认值 20GB。NTS 挂盘只存日志，盘型固定为 CLOUD_SSD，不对外提供。</p>
     */
    public $DiskSize;

    /**
     * @param boolean $Enable <p>是否启用 NTS 传输服务。注意：创建流程按 NTS 结构是否存在判断，传入本结构即启用，本字段当前不参与判断。</p>
     * @param integer $Cpu <p>ntsmaster 与 nts 组件共用的 CPU 核数，单位：核。</p>
     * @param integer $Memory <p>ntsmaster 与 nts 组件共用的内存大小，单位：GB。</p>
     * @param integer $NodeCount <p>nts 组件的节点数，单位：个；ntsmaster 固定 2 节点，由系统分配，不占用本字段。</p>
     * @param integer $DiskSize <p>各 NTS 组件的磁盘容量，单位：GB；不传时使用默认值 20GB。NTS 挂盘只存日志，盘型固定为 CLOUD_SSD，不对外提供。</p>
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
