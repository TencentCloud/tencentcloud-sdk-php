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
 * 计费项内容
 *
 * @method string getSpecId() 获取<p>计费项标签</p>
 * @method void setSpecId(string $SpecId) 设置<p>计费项标签</p>
 * @method string getSpecName() 获取<p>计费项名称</p>
 * @method void setSpecName(string $SpecName) 设置<p>计费项名称</p>
 * @method string getSpecAlias() 获取<p>计费项显示名称</p>
 * @method void setSpecAlias(string $SpecAlias) 设置<p>计费项显示名称</p>
 * @method boolean getAvailable() 获取<p>是否售罄</p>
 * @method void setAvailable(boolean $Available) 设置<p>是否售罄</p>
 * @method array getAvailableRegion() 获取<p>当前资源售罄时，可用的区域有哪些</p>
 * @method void setAvailableRegion(array $AvailableRegion) 设置<p>当前资源售罄时，可用的区域有哪些</p>
 * @method array getSpecFeatures() 获取<p>当前计费项支持的特性</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setSpecFeatures(array $SpecFeatures) 设置<p>当前计费项支持的特性</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getSpecType() 获取<p>计费项类型</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setSpecType(string $SpecType) 设置<p>计费项类型</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getGpuType() 获取<p>GPU类型</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setGpuType(string $GpuType) 设置<p>GPU类型</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getPid() 获取<p>计费项pid</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setPid(string $Pid) 设置<p>计费项pid</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getCategoryId() 获取<p>计费项CategoryId</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setCategoryId(string $CategoryId) 设置<p>计费项CategoryId</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method integer getCpu() 获取<p>CPU核数; 单位为1/1000核，比如100表示0.1核</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setCpu(integer $Cpu) 设置<p>CPU核数; 单位为1/1000核，比如100表示0.1核</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method integer getMemory() 获取<p>内存；单位为1MB</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setMemory(integer $Memory) 设置<p>内存；单位为1MB</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method integer getGpu() 获取<p>总卡数；单位为1/100卡，比如100代表1卡</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setGpu(integer $Gpu) 设置<p>总卡数；单位为1/100卡，比如100代表1卡</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method integer getGpuMemory() 获取<p>显存；单位为1/100GB，比如100代表1GB</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setGpuMemory(integer $GpuMemory) 设置<p>显存；单位为1/100GB，比如100代表1GB</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getCVMInstanceType() 获取<p>cvm类型</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setCVMInstanceType(string $CVMInstanceType) 设置<p>cvm类型</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method boolean getQuotaAllowed() 获取<p>是否被配额限制</p>
 * @method void setQuotaAllowed(boolean $QuotaAllowed) 设置<p>是否被配额限制</p>
 * @method string getInstanceFamily() 获取<p>CVM机型实例族</p>
 * @method void setInstanceFamily(string $InstanceFamily) 设置<p>CVM机型实例族</p>
 * @method array getLocalDiskTypeList() 获取<p>本地磁盘信息</p>
 * @method void setLocalDiskTypeList(array $LocalDiskTypeList) 设置<p>本地磁盘信息</p>
 * @method integer getQuota() 获取<p>规格对应的额度(非精确)</p>
 * @method void setQuota(integer $Quota) 设置<p>规格对应的额度(非精确)</p>
 * @method array getSupportedClusterList() 获取<p>支持的集群队列列表</p>
 * @method void setSupportedClusterList(array $SupportedClusterList) 设置<p>支持的集群队列列表</p>
 * @method array getAvailableZones() 获取<p>可供货的可用区列表</p>
 * @method void setAvailableZones(array $AvailableZones) 设置<p>可供货的可用区列表</p>
 * @method string getSoldOutReason() 获取<p>售罄原因</p>
 * @method void setSoldOutReason(string $SoldOutReason) 设置<p>售罄原因</p>
 */
class Spec extends AbstractModel
{
    /**
     * @var string <p>计费项标签</p>
     */
    public $SpecId;

    /**
     * @var string <p>计费项名称</p>
     */
    public $SpecName;

    /**
     * @var string <p>计费项显示名称</p>
     */
    public $SpecAlias;

    /**
     * @var boolean <p>是否售罄</p>
     */
    public $Available;

    /**
     * @var array <p>当前资源售罄时，可用的区域有哪些</p>
     */
    public $AvailableRegion;

    /**
     * @var array <p>当前计费项支持的特性</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $SpecFeatures;

    /**
     * @var string <p>计费项类型</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $SpecType;

    /**
     * @var string <p>GPU类型</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $GpuType;

    /**
     * @var string <p>计费项pid</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Pid;

    /**
     * @var string <p>计费项CategoryId</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $CategoryId;

    /**
     * @var integer <p>CPU核数; 单位为1/1000核，比如100表示0.1核</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Cpu;

    /**
     * @var integer <p>内存；单位为1MB</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Memory;

    /**
     * @var integer <p>总卡数；单位为1/100卡，比如100代表1卡</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Gpu;

    /**
     * @var integer <p>显存；单位为1/100GB，比如100代表1GB</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $GpuMemory;

    /**
     * @var string <p>cvm类型</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $CVMInstanceType;

    /**
     * @var boolean <p>是否被配额限制</p>
     */
    public $QuotaAllowed;

    /**
     * @var string <p>CVM机型实例族</p>
     */
    public $InstanceFamily;

    /**
     * @var array <p>本地磁盘信息</p>
     */
    public $LocalDiskTypeList;

    /**
     * @var integer <p>规格对应的额度(非精确)</p>
     */
    public $Quota;

    /**
     * @var array <p>支持的集群队列列表</p>
     */
    public $SupportedClusterList;

    /**
     * @var array <p>可供货的可用区列表</p>
     */
    public $AvailableZones;

    /**
     * @var string <p>售罄原因</p>
     */
    public $SoldOutReason;

    /**
     * @param string $SpecId <p>计费项标签</p>
     * @param string $SpecName <p>计费项名称</p>
     * @param string $SpecAlias <p>计费项显示名称</p>
     * @param boolean $Available <p>是否售罄</p>
     * @param array $AvailableRegion <p>当前资源售罄时，可用的区域有哪些</p>
     * @param array $SpecFeatures <p>当前计费项支持的特性</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $SpecType <p>计费项类型</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $GpuType <p>GPU类型</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $Pid <p>计费项pid</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $CategoryId <p>计费项CategoryId</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param integer $Cpu <p>CPU核数; 单位为1/1000核，比如100表示0.1核</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param integer $Memory <p>内存；单位为1MB</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param integer $Gpu <p>总卡数；单位为1/100卡，比如100代表1卡</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param integer $GpuMemory <p>显存；单位为1/100GB，比如100代表1GB</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $CVMInstanceType <p>cvm类型</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param boolean $QuotaAllowed <p>是否被配额限制</p>
     * @param string $InstanceFamily <p>CVM机型实例族</p>
     * @param array $LocalDiskTypeList <p>本地磁盘信息</p>
     * @param integer $Quota <p>规格对应的额度(非精确)</p>
     * @param array $SupportedClusterList <p>支持的集群队列列表</p>
     * @param array $AvailableZones <p>可供货的可用区列表</p>
     * @param string $SoldOutReason <p>售罄原因</p>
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
        if (array_key_exists("SpecId",$param) and $param["SpecId"] !== null) {
            $this->SpecId = $param["SpecId"];
        }

        if (array_key_exists("SpecName",$param) and $param["SpecName"] !== null) {
            $this->SpecName = $param["SpecName"];
        }

        if (array_key_exists("SpecAlias",$param) and $param["SpecAlias"] !== null) {
            $this->SpecAlias = $param["SpecAlias"];
        }

        if (array_key_exists("Available",$param) and $param["Available"] !== null) {
            $this->Available = $param["Available"];
        }

        if (array_key_exists("AvailableRegion",$param) and $param["AvailableRegion"] !== null) {
            $this->AvailableRegion = $param["AvailableRegion"];
        }

        if (array_key_exists("SpecFeatures",$param) and $param["SpecFeatures"] !== null) {
            $this->SpecFeatures = $param["SpecFeatures"];
        }

        if (array_key_exists("SpecType",$param) and $param["SpecType"] !== null) {
            $this->SpecType = $param["SpecType"];
        }

        if (array_key_exists("GpuType",$param) and $param["GpuType"] !== null) {
            $this->GpuType = $param["GpuType"];
        }

        if (array_key_exists("Pid",$param) and $param["Pid"] !== null) {
            $this->Pid = $param["Pid"];
        }

        if (array_key_exists("CategoryId",$param) and $param["CategoryId"] !== null) {
            $this->CategoryId = $param["CategoryId"];
        }

        if (array_key_exists("Cpu",$param) and $param["Cpu"] !== null) {
            $this->Cpu = $param["Cpu"];
        }

        if (array_key_exists("Memory",$param) and $param["Memory"] !== null) {
            $this->Memory = $param["Memory"];
        }

        if (array_key_exists("Gpu",$param) and $param["Gpu"] !== null) {
            $this->Gpu = $param["Gpu"];
        }

        if (array_key_exists("GpuMemory",$param) and $param["GpuMemory"] !== null) {
            $this->GpuMemory = $param["GpuMemory"];
        }

        if (array_key_exists("CVMInstanceType",$param) and $param["CVMInstanceType"] !== null) {
            $this->CVMInstanceType = $param["CVMInstanceType"];
        }

        if (array_key_exists("QuotaAllowed",$param) and $param["QuotaAllowed"] !== null) {
            $this->QuotaAllowed = $param["QuotaAllowed"];
        }

        if (array_key_exists("InstanceFamily",$param) and $param["InstanceFamily"] !== null) {
            $this->InstanceFamily = $param["InstanceFamily"];
        }

        if (array_key_exists("LocalDiskTypeList",$param) and $param["LocalDiskTypeList"] !== null) {
            $this->LocalDiskTypeList = [];
            foreach ($param["LocalDiskTypeList"] as $key => $value){
                $obj = new LocalDiskType();
                $obj->deserialize($value);
                array_push($this->LocalDiskTypeList, $obj);
            }
        }

        if (array_key_exists("Quota",$param) and $param["Quota"] !== null) {
            $this->Quota = $param["Quota"];
        }

        if (array_key_exists("SupportedClusterList",$param) and $param["SupportedClusterList"] !== null) {
            $this->SupportedClusterList = [];
            foreach ($param["SupportedClusterList"] as $key => $value){
                $obj = new ClusterRoomInfo();
                $obj->deserialize($value);
                array_push($this->SupportedClusterList, $obj);
            }
        }

        if (array_key_exists("AvailableZones",$param) and $param["AvailableZones"] !== null) {
            $this->AvailableZones = [];
            foreach ($param["AvailableZones"] as $key => $value){
                $obj = new ZoneInfo();
                $obj->deserialize($value);
                array_push($this->AvailableZones, $obj);
            }
        }

        if (array_key_exists("SoldOutReason",$param) and $param["SoldOutReason"] !== null) {
            $this->SoldOutReason = $param["SoldOutReason"];
        }
    }
}
