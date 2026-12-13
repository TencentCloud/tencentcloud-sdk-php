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
namespace TencentCloud\Tdmq\V20200217\Models;
use TencentCloud\Common\AbstractModel;

/**
 * CreateRocketMQVipInstance请求参数结构体
 *
 * @method string getName() 获取<p>实例名称</p>
 * @method void setName(string $Name) 设置<p>实例名称</p>
 * @method RocketMQVpcInfo getVpcInfo() 获取<p>VPC信息</p>
 * @method void setVpcInfo(RocketMQVpcInfo $VpcInfo) 设置<p>VPC信息</p>
 * @method string getSpec() 获取<p>集群规格，支持规格有 1.通用型:rocket-vip-basic-0; 2.基础型:rocket-vip-basic-1; 3.标准型:rocket-vip-basic-2; 4.高阶Ⅰ型:rocket-vip-basic-3; 5.高阶Ⅱ型:rocket-vip-basic-4</p>
 * @method void setSpec(string $Spec) 设置<p>集群规格，支持规格有 1.通用型:rocket-vip-basic-0; 2.基础型:rocket-vip-basic-1; 3.标准型:rocket-vip-basic-2; 4.高阶Ⅰ型:rocket-vip-basic-3; 5.高阶Ⅱ型:rocket-vip-basic-4</p>
 * @method integer getStorageSize() 获取<p>单节点存储空间，GB为单位，最低100GB</p>
 * @method void setStorageSize(integer $StorageSize) 设置<p>单节点存储空间，GB为单位，最低100GB</p>
 * @method array getZoneIds() 获取<p>节点部署的可用区域ID列表，如广州一区，则是100001，具体可查询腾讯云官网</p>
 * @method void setZoneIds(array $ZoneIds) 设置<p>节点部署的可用区域ID列表，如广州一区，则是100001，具体可查询腾讯云官网</p>
 * @method string getGeneralSkuCode() 获取<p>通用集群规格标识，新购通用集群时必填，从 <a href="https://cloud.tencent.com/document/api/1179/127066">DescribeRocketMQGeneralSKUs</a> 接口返回的 <a href="https://cloud.tencent.com/document/api/1179/46089#GeneralSKU">GeneralSKU</a> 字段获取。</p>
 * @method void setGeneralSkuCode(string $GeneralSkuCode) 设置<p>通用集群规格标识，新购通用集群时必填，从 <a href="https://cloud.tencent.com/document/api/1179/127066">DescribeRocketMQGeneralSKUs</a> 接口返回的 <a href="https://cloud.tencent.com/document/api/1179/46089#GeneralSKU">GeneralSKU</a> 字段获取。</p>
 * @method integer getNodeCount() 获取<p>节点数量，创建专享集群时必填</p>
 * @method void setNodeCount(integer $NodeCount) 设置<p>节点数量，创建专享集群时必填</p>
 * @method boolean getEnablePublic() 获取<p>是否开启公网</p>
 * @method void setEnablePublic(boolean $EnablePublic) 设置<p>是否开启公网</p>
 * @method integer getBandwidth() 获取<p>公网带宽，在开启公网情况下为必传字段</p>
 * @method void setBandwidth(integer $Bandwidth) 设置<p>公网带宽，在开启公网情况下为必传字段</p>
 * @method array getIpRules() 获取<p>公网白名单</p>
 * @method void setIpRules(array $IpRules) 设置<p>公网白名单</p>
 * @method boolean getBillingFlow() 获取<p>公网是否按流量计费</p>
 * @method void setBillingFlow(boolean $BillingFlow) 设置<p>公网是否按流量计费</p>
 * @method integer getMaxTopicNum() 获取<p>最大topic数量</p>
 * @method void setMaxTopicNum(integer $MaxTopicNum) 设置<p>最大topic数量</p>
 * @method string getPayMode() 获取<p>计费模式</p><p>枚举值：</p><ul><li>POSTPAID： 后付费</li><li>PREPAID： 预付费</li></ul>
 * @method void setPayMode(string $PayMode) 设置<p>计费模式</p><p>枚举值：</p><ul><li>POSTPAID： 后付费</li><li>PREPAID： 预付费</li></ul>
 * @method integer getTimeSpan() 获取<p>购买时长，月为单位</p>
 * @method void setTimeSpan(integer $TimeSpan) 设置<p>购买时长，月为单位</p>
 * @method integer getRenewFlag() 获取<p>是否自动续费</p>
 * @method void setRenewFlag(integer $RenewFlag) 设置<p>是否自动续费</p>
 * @method array getTags() 获取<p>标签</p>
 * @method void setTags(array $Tags) 设置<p>标签</p>
 * @method boolean getSupportsMigrateToCloud() 获取<p>是否用于迁移上云，默认为false</p>
 * @method void setSupportsMigrateToCloud(boolean $SupportsMigrateToCloud) 设置<p>是否用于迁移上云，默认为false</p>
 */
class CreateRocketMQVipInstanceRequest extends AbstractModel
{
    /**
     * @var string <p>实例名称</p>
     */
    public $Name;

    /**
     * @var RocketMQVpcInfo <p>VPC信息</p>
     */
    public $VpcInfo;

    /**
     * @var string <p>集群规格，支持规格有 1.通用型:rocket-vip-basic-0; 2.基础型:rocket-vip-basic-1; 3.标准型:rocket-vip-basic-2; 4.高阶Ⅰ型:rocket-vip-basic-3; 5.高阶Ⅱ型:rocket-vip-basic-4</p>
     */
    public $Spec;

    /**
     * @var integer <p>单节点存储空间，GB为单位，最低100GB</p>
     */
    public $StorageSize;

    /**
     * @var array <p>节点部署的可用区域ID列表，如广州一区，则是100001，具体可查询腾讯云官网</p>
     */
    public $ZoneIds;

    /**
     * @var string <p>通用集群规格标识，新购通用集群时必填，从 <a href="https://cloud.tencent.com/document/api/1179/127066">DescribeRocketMQGeneralSKUs</a> 接口返回的 <a href="https://cloud.tencent.com/document/api/1179/46089#GeneralSKU">GeneralSKU</a> 字段获取。</p>
     */
    public $GeneralSkuCode;

    /**
     * @var integer <p>节点数量，创建专享集群时必填</p>
     */
    public $NodeCount;

    /**
     * @var boolean <p>是否开启公网</p>
     */
    public $EnablePublic;

    /**
     * @var integer <p>公网带宽，在开启公网情况下为必传字段</p>
     */
    public $Bandwidth;

    /**
     * @var array <p>公网白名单</p>
     */
    public $IpRules;

    /**
     * @var boolean <p>公网是否按流量计费</p>
     */
    public $BillingFlow;

    /**
     * @var integer <p>最大topic数量</p>
     */
    public $MaxTopicNum;

    /**
     * @var string <p>计费模式</p><p>枚举值：</p><ul><li>POSTPAID： 后付费</li><li>PREPAID： 预付费</li></ul>
     */
    public $PayMode;

    /**
     * @var integer <p>购买时长，月为单位</p>
     */
    public $TimeSpan;

    /**
     * @var integer <p>是否自动续费</p>
     */
    public $RenewFlag;

    /**
     * @var array <p>标签</p>
     */
    public $Tags;

    /**
     * @var boolean <p>是否用于迁移上云，默认为false</p>
     * @deprecated
     */
    public $SupportsMigrateToCloud;

    /**
     * @param string $Name <p>实例名称</p>
     * @param RocketMQVpcInfo $VpcInfo <p>VPC信息</p>
     * @param string $Spec <p>集群规格，支持规格有 1.通用型:rocket-vip-basic-0; 2.基础型:rocket-vip-basic-1; 3.标准型:rocket-vip-basic-2; 4.高阶Ⅰ型:rocket-vip-basic-3; 5.高阶Ⅱ型:rocket-vip-basic-4</p>
     * @param integer $StorageSize <p>单节点存储空间，GB为单位，最低100GB</p>
     * @param array $ZoneIds <p>节点部署的可用区域ID列表，如广州一区，则是100001，具体可查询腾讯云官网</p>
     * @param string $GeneralSkuCode <p>通用集群规格标识，新购通用集群时必填，从 <a href="https://cloud.tencent.com/document/api/1179/127066">DescribeRocketMQGeneralSKUs</a> 接口返回的 <a href="https://cloud.tencent.com/document/api/1179/46089#GeneralSKU">GeneralSKU</a> 字段获取。</p>
     * @param integer $NodeCount <p>节点数量，创建专享集群时必填</p>
     * @param boolean $EnablePublic <p>是否开启公网</p>
     * @param integer $Bandwidth <p>公网带宽，在开启公网情况下为必传字段</p>
     * @param array $IpRules <p>公网白名单</p>
     * @param boolean $BillingFlow <p>公网是否按流量计费</p>
     * @param integer $MaxTopicNum <p>最大topic数量</p>
     * @param string $PayMode <p>计费模式</p><p>枚举值：</p><ul><li>POSTPAID： 后付费</li><li>PREPAID： 预付费</li></ul>
     * @param integer $TimeSpan <p>购买时长，月为单位</p>
     * @param integer $RenewFlag <p>是否自动续费</p>
     * @param array $Tags <p>标签</p>
     * @param boolean $SupportsMigrateToCloud <p>是否用于迁移上云，默认为false</p>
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
        if (array_key_exists("Name",$param) and $param["Name"] !== null) {
            $this->Name = $param["Name"];
        }

        if (array_key_exists("VpcInfo",$param) and $param["VpcInfo"] !== null) {
            $this->VpcInfo = new RocketMQVpcInfo();
            $this->VpcInfo->deserialize($param["VpcInfo"]);
        }

        if (array_key_exists("Spec",$param) and $param["Spec"] !== null) {
            $this->Spec = $param["Spec"];
        }

        if (array_key_exists("StorageSize",$param) and $param["StorageSize"] !== null) {
            $this->StorageSize = $param["StorageSize"];
        }

        if (array_key_exists("ZoneIds",$param) and $param["ZoneIds"] !== null) {
            $this->ZoneIds = $param["ZoneIds"];
        }

        if (array_key_exists("GeneralSkuCode",$param) and $param["GeneralSkuCode"] !== null) {
            $this->GeneralSkuCode = $param["GeneralSkuCode"];
        }

        if (array_key_exists("NodeCount",$param) and $param["NodeCount"] !== null) {
            $this->NodeCount = $param["NodeCount"];
        }

        if (array_key_exists("EnablePublic",$param) and $param["EnablePublic"] !== null) {
            $this->EnablePublic = $param["EnablePublic"];
        }

        if (array_key_exists("Bandwidth",$param) and $param["Bandwidth"] !== null) {
            $this->Bandwidth = $param["Bandwidth"];
        }

        if (array_key_exists("IpRules",$param) and $param["IpRules"] !== null) {
            $this->IpRules = [];
            foreach ($param["IpRules"] as $key => $value){
                $obj = new PublicAccessRule();
                $obj->deserialize($value);
                array_push($this->IpRules, $obj);
            }
        }

        if (array_key_exists("BillingFlow",$param) and $param["BillingFlow"] !== null) {
            $this->BillingFlow = $param["BillingFlow"];
        }

        if (array_key_exists("MaxTopicNum",$param) and $param["MaxTopicNum"] !== null) {
            $this->MaxTopicNum = $param["MaxTopicNum"];
        }

        if (array_key_exists("PayMode",$param) and $param["PayMode"] !== null) {
            $this->PayMode = $param["PayMode"];
        }

        if (array_key_exists("TimeSpan",$param) and $param["TimeSpan"] !== null) {
            $this->TimeSpan = $param["TimeSpan"];
        }

        if (array_key_exists("RenewFlag",$param) and $param["RenewFlag"] !== null) {
            $this->RenewFlag = $param["RenewFlag"];
        }

        if (array_key_exists("Tags",$param) and $param["Tags"] !== null) {
            $this->Tags = [];
            foreach ($param["Tags"] as $key => $value){
                $obj = new Tag();
                $obj->deserialize($value);
                array_push($this->Tags, $obj);
            }
        }

        if (array_key_exists("SupportsMigrateToCloud",$param) and $param["SupportsMigrateToCloud"] !== null) {
            $this->SupportsMigrateToCloud = $param["SupportsMigrateToCloud"];
        }
    }
}
