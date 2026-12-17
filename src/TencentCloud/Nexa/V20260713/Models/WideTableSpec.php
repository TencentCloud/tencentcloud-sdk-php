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
 * WideTableSpec 宽表引擎规格的对外契约，创建实例与添加引擎两个入口共用；流程内部规格见 workflow/types.WideTableSpec。
 *
 * @method string getStorageType() 获取存储类型：直管新建支持 CLOUD_HSSD（增强 SSD）与 LOCAL_SSD（本地 SSD）；转发沿用 CLOUD_SSD、LOCAL_SSD 及原有别名
 * @method void setStorageType(string $StorageType) 设置存储类型：直管新建支持 CLOUD_HSSD（增强 SSD）与 LOCAL_SSD（本地 SSD）；转发沿用 CLOUD_SSD、LOCAL_SSD 及原有别名
 * @method integer getCpu() 获取CPU核数（整数核）
 * @method void setCpu(integer $Cpu) 设置CPU核数（整数核）
 * @method integer getMemory() 获取内存大小(GB)，整数
 * @method void setMemory(integer $Memory) 设置内存大小(GB)，整数
 * @method integer getDiskSize() 获取单节点磁盘容量(GB)
 * @method void setDiskSize(integer $DiskSize) 设置单节点磁盘容量(GB)
 * @method integer getNodeCount() 获取宽表数据节点数：基础版必须为1；高可用版必须至少3，须显式传入
 * @method void setNodeCount(integer $NodeCount) 设置宽表数据节点数：基础版必须为1；高可用版必须至少3，须显式传入
 */
class WideTableSpec extends AbstractModel
{
    /**
     * @var string 存储类型：直管新建支持 CLOUD_HSSD（增强 SSD）与 LOCAL_SSD（本地 SSD）；转发沿用 CLOUD_SSD、LOCAL_SSD 及原有别名
     */
    public $StorageType;

    /**
     * @var integer CPU核数（整数核）
     */
    public $Cpu;

    /**
     * @var integer 内存大小(GB)，整数
     */
    public $Memory;

    /**
     * @var integer 单节点磁盘容量(GB)
     */
    public $DiskSize;

    /**
     * @var integer 宽表数据节点数：基础版必须为1；高可用版必须至少3，须显式传入
     */
    public $NodeCount;

    /**
     * @param string $StorageType 存储类型：直管新建支持 CLOUD_HSSD（增强 SSD）与 LOCAL_SSD（本地 SSD）；转发沿用 CLOUD_SSD、LOCAL_SSD 及原有别名
     * @param integer $Cpu CPU核数（整数核）
     * @param integer $Memory 内存大小(GB)，整数
     * @param integer $DiskSize 单节点磁盘容量(GB)
     * @param integer $NodeCount 宽表数据节点数：基础版必须为1；高可用版必须至少3，须显式传入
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
        if (array_key_exists("StorageType",$param) and $param["StorageType"] !== null) {
            $this->StorageType = $param["StorageType"];
        }

        if (array_key_exists("Cpu",$param) and $param["Cpu"] !== null) {
            $this->Cpu = $param["Cpu"];
        }

        if (array_key_exists("Memory",$param) and $param["Memory"] !== null) {
            $this->Memory = $param["Memory"];
        }

        if (array_key_exists("DiskSize",$param) and $param["DiskSize"] !== null) {
            $this->DiskSize = $param["DiskSize"];
        }

        if (array_key_exists("NodeCount",$param) and $param["NodeCount"] !== null) {
            $this->NodeCount = $param["NodeCount"];
        }
    }
}
