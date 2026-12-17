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
 * SearchSpec 搜索引擎规格（SearchMaster + Search + SearchDashboard）
 *
 * @method boolean getEnable() 获取是否启用搜索引擎
 * @method void setEnable(boolean $Enable) 设置是否启用搜索引擎
 * @method integer getCpu() 获取CPU核数
 * @method void setCpu(integer $Cpu) 设置CPU核数
 * @method integer getMemory() 获取内存大小(GB)
 * @method void setMemory(integer $Memory) 设置内存大小(GB)
 * @method integer getNodeCount() 获取节点数量
 * @method void setNodeCount(integer $NodeCount) 设置节点数量
 * @method integer getDiskSize() 获取磁盘大小(GB)，不传时使用默认值
 * @method void setDiskSize(integer $DiskSize) 设置磁盘大小(GB)，不传时使用默认值
 * @method string getStorageType() 获取存储类型，不传时默认云盘（CLOUD_SSD）
 * @method void setStorageType(string $StorageType) 设置存储类型，不传时默认云盘（CLOUD_SSD）
 * @method boolean getEnableDashboard() 获取是否启用 SearchDashboard 组件，默认关闭
 * @method void setEnableDashboard(boolean $EnableDashboard) 设置是否启用 SearchDashboard 组件，默认关闭
 */
class SearchSpec extends AbstractModel
{
    /**
     * @var boolean 是否启用搜索引擎
     */
    public $Enable;

    /**
     * @var integer CPU核数
     */
    public $Cpu;

    /**
     * @var integer 内存大小(GB)
     */
    public $Memory;

    /**
     * @var integer 节点数量
     */
    public $NodeCount;

    /**
     * @var integer 磁盘大小(GB)，不传时使用默认值
     */
    public $DiskSize;

    /**
     * @var string 存储类型，不传时默认云盘（CLOUD_SSD）
     */
    public $StorageType;

    /**
     * @var boolean 是否启用 SearchDashboard 组件，默认关闭
     */
    public $EnableDashboard;

    /**
     * @param boolean $Enable 是否启用搜索引擎
     * @param integer $Cpu CPU核数
     * @param integer $Memory 内存大小(GB)
     * @param integer $NodeCount 节点数量
     * @param integer $DiskSize 磁盘大小(GB)，不传时使用默认值
     * @param string $StorageType 存储类型，不传时默认云盘（CLOUD_SSD）
     * @param boolean $EnableDashboard 是否启用 SearchDashboard 组件，默认关闭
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

        if (array_key_exists("StorageType",$param) and $param["StorageType"] !== null) {
            $this->StorageType = $param["StorageType"];
        }

        if (array_key_exists("EnableDashboard",$param) and $param["EnableDashboard"] !== null) {
            $this->EnableDashboard = $param["EnableDashboard"];
        }
    }
}
