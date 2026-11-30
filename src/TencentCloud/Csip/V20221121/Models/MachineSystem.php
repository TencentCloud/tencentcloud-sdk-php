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
namespace TencentCloud\Csip\V20221121\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 主机资产指纹-资源监控
 *
 * @method string getCpu() 获取<p>CPU信息</p>
 * @method void setCpu(string $Cpu) 设置<p>CPU信息</p>
 * @method string getCpuLoad() 获取<p>CPU使用率</p>
 * @method void setCpuLoad(string $CpuLoad) 设置<p>CPU使用率</p>
 * @method string getCpuLoadNum() 获取<p>CPU负载指标</p>
 * @method void setCpuLoadNum(string $CpuLoadNum) 设置<p>CPU负载指标</p>
 * @method integer getCpuSize() 获取<p>CPU核数</p>
 * @method void setCpuSize(integer $CpuSize) 设置<p>CPU核数</p>
 * @method string getDiskLoad() 获取<p>磁盘使用率</p>
 * @method void setDiskLoad(string $DiskLoad) 设置<p>磁盘使用率</p>
 * @method integer getDiskSize() 获取<p>磁盘大小(MB)</p>
 * @method void setDiskSize(integer $DiskSize) 设置<p>磁盘大小(MB)</p>
 * @method integer getFirstTime() 获取<p>首次采集时间（Unix时间戳）</p>
 * @method void setFirstTime(integer $FirstTime) 设置<p>首次采集时间（Unix时间戳）</p>
 * @method integer getIsNew() 获取<p>是否新增</p>
 * @method void setIsNew(integer $IsNew) 设置<p>是否新增</p>
 * @method MachineBaseInfo getMachineInfo() 获取<p>主机基本信息</p>
 * @method void setMachineInfo(MachineBaseInfo $MachineInfo) 设置<p>主机基本信息</p>
 * @method string getMemLoad() 获取<p>内存使用率</p>
 * @method void setMemLoad(string $MemLoad) 设置<p>内存使用率</p>
 * @method integer getMemSize() 获取<p>内存大小(MB)</p>
 * @method void setMemSize(integer $MemSize) 设置<p>内存大小(MB)</p>
 * @method integer getPartitionCount() 获取<p>分区数</p>
 * @method void setPartitionCount(integer $PartitionCount) 设置<p>分区数</p>
 * @method integer getUpdateTime() 获取<p>数据更新时间（Unix时间戳）</p>
 * @method void setUpdateTime(integer $UpdateTime) 设置<p>数据更新时间（Unix时间戳）</p>
 */
class MachineSystem extends AbstractModel
{
    /**
     * @var string <p>CPU信息</p>
     */
    public $Cpu;

    /**
     * @var string <p>CPU使用率</p>
     */
    public $CpuLoad;

    /**
     * @var string <p>CPU负载指标</p>
     */
    public $CpuLoadNum;

    /**
     * @var integer <p>CPU核数</p>
     */
    public $CpuSize;

    /**
     * @var string <p>磁盘使用率</p>
     */
    public $DiskLoad;

    /**
     * @var integer <p>磁盘大小(MB)</p>
     */
    public $DiskSize;

    /**
     * @var integer <p>首次采集时间（Unix时间戳）</p>
     */
    public $FirstTime;

    /**
     * @var integer <p>是否新增</p>
     */
    public $IsNew;

    /**
     * @var MachineBaseInfo <p>主机基本信息</p>
     */
    public $MachineInfo;

    /**
     * @var string <p>内存使用率</p>
     */
    public $MemLoad;

    /**
     * @var integer <p>内存大小(MB)</p>
     */
    public $MemSize;

    /**
     * @var integer <p>分区数</p>
     */
    public $PartitionCount;

    /**
     * @var integer <p>数据更新时间（Unix时间戳）</p>
     */
    public $UpdateTime;

    /**
     * @param string $Cpu <p>CPU信息</p>
     * @param string $CpuLoad <p>CPU使用率</p>
     * @param string $CpuLoadNum <p>CPU负载指标</p>
     * @param integer $CpuSize <p>CPU核数</p>
     * @param string $DiskLoad <p>磁盘使用率</p>
     * @param integer $DiskSize <p>磁盘大小(MB)</p>
     * @param integer $FirstTime <p>首次采集时间（Unix时间戳）</p>
     * @param integer $IsNew <p>是否新增</p>
     * @param MachineBaseInfo $MachineInfo <p>主机基本信息</p>
     * @param string $MemLoad <p>内存使用率</p>
     * @param integer $MemSize <p>内存大小(MB)</p>
     * @param integer $PartitionCount <p>分区数</p>
     * @param integer $UpdateTime <p>数据更新时间（Unix时间戳）</p>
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
        if (array_key_exists("Cpu",$param) and $param["Cpu"] !== null) {
            $this->Cpu = $param["Cpu"];
        }

        if (array_key_exists("CpuLoad",$param) and $param["CpuLoad"] !== null) {
            $this->CpuLoad = $param["CpuLoad"];
        }

        if (array_key_exists("CpuLoadNum",$param) and $param["CpuLoadNum"] !== null) {
            $this->CpuLoadNum = $param["CpuLoadNum"];
        }

        if (array_key_exists("CpuSize",$param) and $param["CpuSize"] !== null) {
            $this->CpuSize = $param["CpuSize"];
        }

        if (array_key_exists("DiskLoad",$param) and $param["DiskLoad"] !== null) {
            $this->DiskLoad = $param["DiskLoad"];
        }

        if (array_key_exists("DiskSize",$param) and $param["DiskSize"] !== null) {
            $this->DiskSize = $param["DiskSize"];
        }

        if (array_key_exists("FirstTime",$param) and $param["FirstTime"] !== null) {
            $this->FirstTime = $param["FirstTime"];
        }

        if (array_key_exists("IsNew",$param) and $param["IsNew"] !== null) {
            $this->IsNew = $param["IsNew"];
        }

        if (array_key_exists("MachineInfo",$param) and $param["MachineInfo"] !== null) {
            $this->MachineInfo = new MachineBaseInfo();
            $this->MachineInfo->deserialize($param["MachineInfo"]);
        }

        if (array_key_exists("MemLoad",$param) and $param["MemLoad"] !== null) {
            $this->MemLoad = $param["MemLoad"];
        }

        if (array_key_exists("MemSize",$param) and $param["MemSize"] !== null) {
            $this->MemSize = $param["MemSize"];
        }

        if (array_key_exists("PartitionCount",$param) and $param["PartitionCount"] !== null) {
            $this->PartitionCount = $param["PartitionCount"];
        }

        if (array_key_exists("UpdateTime",$param) and $param["UpdateTime"] !== null) {
            $this->UpdateTime = $param["UpdateTime"];
        }
    }
}
