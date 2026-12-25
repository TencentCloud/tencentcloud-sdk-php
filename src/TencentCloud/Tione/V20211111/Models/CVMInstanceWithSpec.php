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
 * CVM实例信息与TI配置项信息
 *
 * @method string getId() 获取<p>CVM实例ID</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setId(string $Id) 设置<p>CVM实例ID</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getName() 获取<p>CVM实例名称</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setName(string $Name) 设置<p>CVM实例名称</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method Spec getSpec() 获取<p>配置项</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setSpec(Spec $Spec) 设置<p>配置项</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method float getPrice() 获取<p>刊例价</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setPrice(float $Price) 设置<p>刊例价</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method array getRejectedReasons() 获取<p>无法纳管原因</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setRejectedReasons(array $RejectedReasons) 设置<p>无法纳管原因</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method array getSecurityGroupIds() 获取<p>相关安全组ID</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setSecurityGroupIds(array $SecurityGroupIds) 设置<p>相关安全组ID</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method VPCInfo getVirtualPrivateCloud() 获取<p>VPC相关信息</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setVirtualPrivateCloud(VPCInfo $VirtualPrivateCloud) 设置<p>VPC相关信息</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method SystemDisk getSystemDisk() 获取<p>系统盘信息</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setSystemDisk(SystemDisk $SystemDisk) 设置<p>系统盘信息</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method array getDataDisks() 获取<p>数据盘信息</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setDataDisks(array $DataDisks) 设置<p>数据盘信息</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method array getTagSet() 获取<p>节点的标签信息</p>
 * @method void setTagSet(array $TagSet) 设置<p>节点的标签信息</p>
 * @method array getLocalDiskTypeList() 获取<p>本地盘信息</p>
 * @method void setLocalDiskTypeList(array $LocalDiskTypeList) 设置<p>本地盘信息</p>
 * @method integer getQuota() 获取<p>队列ID</p>
 * @method void setQuota(integer $Quota) 设置<p>队列ID</p>
 */
class CVMInstanceWithSpec extends AbstractModel
{
    /**
     * @var string <p>CVM实例ID</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Id;

    /**
     * @var string <p>CVM实例名称</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Name;

    /**
     * @var Spec <p>配置项</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Spec;

    /**
     * @var float <p>刊例价</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Price;

    /**
     * @var array <p>无法纳管原因</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $RejectedReasons;

    /**
     * @var array <p>相关安全组ID</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $SecurityGroupIds;

    /**
     * @var VPCInfo <p>VPC相关信息</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $VirtualPrivateCloud;

    /**
     * @var SystemDisk <p>系统盘信息</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $SystemDisk;

    /**
     * @var array <p>数据盘信息</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $DataDisks;

    /**
     * @var array <p>节点的标签信息</p>
     */
    public $TagSet;

    /**
     * @var array <p>本地盘信息</p>
     */
    public $LocalDiskTypeList;

    /**
     * @var integer <p>队列ID</p>
     */
    public $Quota;

    /**
     * @param string $Id <p>CVM实例ID</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $Name <p>CVM实例名称</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param Spec $Spec <p>配置项</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param float $Price <p>刊例价</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param array $RejectedReasons <p>无法纳管原因</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param array $SecurityGroupIds <p>相关安全组ID</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param VPCInfo $VirtualPrivateCloud <p>VPC相关信息</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param SystemDisk $SystemDisk <p>系统盘信息</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param array $DataDisks <p>数据盘信息</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param array $TagSet <p>节点的标签信息</p>
     * @param array $LocalDiskTypeList <p>本地盘信息</p>
     * @param integer $Quota <p>队列ID</p>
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
        if (array_key_exists("Id",$param) and $param["Id"] !== null) {
            $this->Id = $param["Id"];
        }

        if (array_key_exists("Name",$param) and $param["Name"] !== null) {
            $this->Name = $param["Name"];
        }

        if (array_key_exists("Spec",$param) and $param["Spec"] !== null) {
            $this->Spec = new Spec();
            $this->Spec->deserialize($param["Spec"]);
        }

        if (array_key_exists("Price",$param) and $param["Price"] !== null) {
            $this->Price = $param["Price"];
        }

        if (array_key_exists("RejectedReasons",$param) and $param["RejectedReasons"] !== null) {
            $this->RejectedReasons = $param["RejectedReasons"];
        }

        if (array_key_exists("SecurityGroupIds",$param) and $param["SecurityGroupIds"] !== null) {
            $this->SecurityGroupIds = $param["SecurityGroupIds"];
        }

        if (array_key_exists("VirtualPrivateCloud",$param) and $param["VirtualPrivateCloud"] !== null) {
            $this->VirtualPrivateCloud = new VPCInfo();
            $this->VirtualPrivateCloud->deserialize($param["VirtualPrivateCloud"]);
        }

        if (array_key_exists("SystemDisk",$param) and $param["SystemDisk"] !== null) {
            $this->SystemDisk = new SystemDisk();
            $this->SystemDisk->deserialize($param["SystemDisk"]);
        }

        if (array_key_exists("DataDisks",$param) and $param["DataDisks"] !== null) {
            $this->DataDisks = [];
            foreach ($param["DataDisks"] as $key => $value){
                $obj = new DataDisk();
                $obj->deserialize($value);
                array_push($this->DataDisks, $obj);
            }
        }

        if (array_key_exists("TagSet",$param) and $param["TagSet"] !== null) {
            $this->TagSet = [];
            foreach ($param["TagSet"] as $key => $value){
                $obj = new Tag();
                $obj->deserialize($value);
                array_push($this->TagSet, $obj);
            }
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
    }
}
