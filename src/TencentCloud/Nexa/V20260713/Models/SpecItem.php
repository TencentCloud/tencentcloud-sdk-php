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
 * <p>SpecItem 售卖规格项。StorageType、SpecType 仅 Engine=WideTable 时返回，其余字段各引擎通用</p>
 *
 * @method string getSpecCode() 获取<p>规格编码，格式为 {CPU}C{内存}G，如 1C2G。宽表引擎下同一编码可能对应云盘和本地盘两种档位，需结合 StorageType 区分</p>
 * @method void setSpecCode(string $SpecCode) 设置<p>规格编码，格式为 {CPU}C{内存}G，如 1C2G。宽表引擎下同一编码可能对应云盘和本地盘两种档位，需结合 StorageType 区分</p>
 * @method string getSpecName() 获取<p>规格名称。宽表引擎当前不返回名称，该字段为空字符串</p>
 * @method void setSpecName(string $SpecName) 设置<p>规格名称。宽表引擎当前不返回名称，该字段为空字符串</p>
 * @method integer getCpu() 获取<p>CPU 核数</p>
 * @method void setCpu(integer $Cpu) 设置<p>CPU 核数</p>
 * @method integer getMemory() 获取<p>内存大小(GB)</p>
 * @method void setMemory(integer $Memory) 设置<p>内存大小(GB)</p>
 * @method integer getDisk() 获取<p>默认磁盘大小(GB)</p>
 * @method void setDisk(integer $Disk) 设置<p>默认磁盘大小(GB)</p>
 * @method integer getDiskMin() 获取<p>磁盘大小下限(GB)，创建实例时 DiskSize 的取值下限</p>
 * @method void setDiskMin(integer $DiskMin) 设置<p>磁盘大小下限(GB)，创建实例时 DiskSize 的取值下限</p>
 * @method integer getDiskMax() 获取<p>磁盘大小上限(GB)，创建实例时 DiskSize 的取值上限</p>
 * @method void setDiskMax(integer $DiskMax) 设置<p>磁盘大小上限(GB)，创建实例时 DiskSize 的取值上限</p>
 * @method integer getNodeMin() 获取<p>节点数下限，创建实例时 NodeCount 的取值下限</p>
 * @method void setNodeMin(integer $NodeMin) 设置<p>节点数下限，创建实例时 NodeCount 的取值下限</p>
 * @method integer getNodeMax() 获取<p>节点数上限，创建实例时 NodeCount 的取值上限</p>
 * @method void setNodeMax(integer $NodeMax) 设置<p>节点数上限，创建实例时 NodeCount 的取值上限</p>
 * @method array getDiskTypes() 获取<p>支持的磁盘类型。取值：CLOUD_PREMIUM-高性能云盘、CLOUD_SSD-云盘、CLOUD_HSSD-增强型云盘。宽表引擎固定返回空数组，盘型请看 StorageType</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setDiskTypes(array $DiskTypes) 设置<p>支持的磁盘类型。取值：CLOUD_PREMIUM-高性能云盘、CLOUD_SSD-云盘、CLOUD_HSSD-增强型云盘。宽表引擎固定返回空数组，盘型请看 StorageType</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getStorageType() 获取<p>宽表盘型，仅 Engine=WideTable 时返回。取值：CLOUD_SSD-云盘、LOCAL_SSD-本地SSD盘</p>
 * @method void setStorageType(string $StorageType) 设置<p>宽表盘型，仅 Engine=WideTable 时返回。取值：CLOUD_SSD-云盘、LOCAL_SSD-本地SSD盘</p>
 * @method string getSpecType() 获取<p>宽表规格类型（CPU:内存），仅 Engine=WideTable 时返回。取值：1:2、1:4，仅供展示筛选，创建实例时无需传入</p>
 * @method void setSpecType(string $SpecType) 设置<p>宽表规格类型（CPU:内存），仅 Engine=WideTable 时返回。取值：1:2、1:4，仅供展示筛选，创建实例时无需传入</p>
 */
class SpecItem extends AbstractModel
{
    /**
     * @var string <p>规格编码，格式为 {CPU}C{内存}G，如 1C2G。宽表引擎下同一编码可能对应云盘和本地盘两种档位，需结合 StorageType 区分</p>
     */
    public $SpecCode;

    /**
     * @var string <p>规格名称。宽表引擎当前不返回名称，该字段为空字符串</p>
     */
    public $SpecName;

    /**
     * @var integer <p>CPU 核数</p>
     */
    public $Cpu;

    /**
     * @var integer <p>内存大小(GB)</p>
     */
    public $Memory;

    /**
     * @var integer <p>默认磁盘大小(GB)</p>
     */
    public $Disk;

    /**
     * @var integer <p>磁盘大小下限(GB)，创建实例时 DiskSize 的取值下限</p>
     */
    public $DiskMin;

    /**
     * @var integer <p>磁盘大小上限(GB)，创建实例时 DiskSize 的取值上限</p>
     */
    public $DiskMax;

    /**
     * @var integer <p>节点数下限，创建实例时 NodeCount 的取值下限</p>
     */
    public $NodeMin;

    /**
     * @var integer <p>节点数上限，创建实例时 NodeCount 的取值上限</p>
     */
    public $NodeMax;

    /**
     * @var array <p>支持的磁盘类型。取值：CLOUD_PREMIUM-高性能云盘、CLOUD_SSD-云盘、CLOUD_HSSD-增强型云盘。宽表引擎固定返回空数组，盘型请看 StorageType</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $DiskTypes;

    /**
     * @var string <p>宽表盘型，仅 Engine=WideTable 时返回。取值：CLOUD_SSD-云盘、LOCAL_SSD-本地SSD盘</p>
     */
    public $StorageType;

    /**
     * @var string <p>宽表规格类型（CPU:内存），仅 Engine=WideTable 时返回。取值：1:2、1:4，仅供展示筛选，创建实例时无需传入</p>
     */
    public $SpecType;

    /**
     * @param string $SpecCode <p>规格编码，格式为 {CPU}C{内存}G，如 1C2G。宽表引擎下同一编码可能对应云盘和本地盘两种档位，需结合 StorageType 区分</p>
     * @param string $SpecName <p>规格名称。宽表引擎当前不返回名称，该字段为空字符串</p>
     * @param integer $Cpu <p>CPU 核数</p>
     * @param integer $Memory <p>内存大小(GB)</p>
     * @param integer $Disk <p>默认磁盘大小(GB)</p>
     * @param integer $DiskMin <p>磁盘大小下限(GB)，创建实例时 DiskSize 的取值下限</p>
     * @param integer $DiskMax <p>磁盘大小上限(GB)，创建实例时 DiskSize 的取值上限</p>
     * @param integer $NodeMin <p>节点数下限，创建实例时 NodeCount 的取值下限</p>
     * @param integer $NodeMax <p>节点数上限，创建实例时 NodeCount 的取值上限</p>
     * @param array $DiskTypes <p>支持的磁盘类型。取值：CLOUD_PREMIUM-高性能云盘、CLOUD_SSD-云盘、CLOUD_HSSD-增强型云盘。宽表引擎固定返回空数组，盘型请看 StorageType</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $StorageType <p>宽表盘型，仅 Engine=WideTable 时返回。取值：CLOUD_SSD-云盘、LOCAL_SSD-本地SSD盘</p>
     * @param string $SpecType <p>宽表规格类型（CPU:内存），仅 Engine=WideTable 时返回。取值：1:2、1:4，仅供展示筛选，创建实例时无需传入</p>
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
        if (array_key_exists("SpecCode",$param) and $param["SpecCode"] !== null) {
            $this->SpecCode = $param["SpecCode"];
        }

        if (array_key_exists("SpecName",$param) and $param["SpecName"] !== null) {
            $this->SpecName = $param["SpecName"];
        }

        if (array_key_exists("Cpu",$param) and $param["Cpu"] !== null) {
            $this->Cpu = $param["Cpu"];
        }

        if (array_key_exists("Memory",$param) and $param["Memory"] !== null) {
            $this->Memory = $param["Memory"];
        }

        if (array_key_exists("Disk",$param) and $param["Disk"] !== null) {
            $this->Disk = $param["Disk"];
        }

        if (array_key_exists("DiskMin",$param) and $param["DiskMin"] !== null) {
            $this->DiskMin = $param["DiskMin"];
        }

        if (array_key_exists("DiskMax",$param) and $param["DiskMax"] !== null) {
            $this->DiskMax = $param["DiskMax"];
        }

        if (array_key_exists("NodeMin",$param) and $param["NodeMin"] !== null) {
            $this->NodeMin = $param["NodeMin"];
        }

        if (array_key_exists("NodeMax",$param) and $param["NodeMax"] !== null) {
            $this->NodeMax = $param["NodeMax"];
        }

        if (array_key_exists("DiskTypes",$param) and $param["DiskTypes"] !== null) {
            $this->DiskTypes = $param["DiskTypes"];
        }

        if (array_key_exists("StorageType",$param) and $param["StorageType"] !== null) {
            $this->StorageType = $param["StorageType"];
        }

        if (array_key_exists("SpecType",$param) and $param["SpecType"] !== null) {
            $this->SpecType = $param["SpecType"];
        }
    }
}
