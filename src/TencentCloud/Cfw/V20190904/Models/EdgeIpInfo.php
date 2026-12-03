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
namespace TencentCloud\Cfw\V20190904\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 边界防火墙公网IP开关列表
 *
 * @method string getPublicIp() 获取<p>公网IP</p>
 * @method void setPublicIp(string $PublicIp) 设置<p>公网IP</p>
 * @method integer getPublicIpType() 获取<p>公网 IP 类型 1 公网,2 弹性,3 弹性ipv6,4 anycastIP, 6 HighQualityEIP</p>
 * @method void setPublicIpType(integer $PublicIpType) 设置<p>公网 IP 类型 1 公网,2 弹性,3 弹性ipv6,4 anycastIP, 6 HighQualityEIP</p>
 * @method string getInstanceId() 获取<p>实例ID</p>
 * @method void setInstanceId(string $InstanceId) 设置<p>实例ID</p>
 * @method string getInstanceName() 获取<p>实例名</p>
 * @method void setInstanceName(string $InstanceName) 设置<p>实例名</p>
 * @method string getIntranetIp() 获取<p>内网IP</p>
 * @method void setIntranetIp(string $IntranetIp) 设置<p>内网IP</p>
 * @method string getAssetType() 获取<p>资产类型</p>
 * @method void setAssetType(string $AssetType) 设置<p>资产类型</p>
 * @method string getRegion() 获取<p>地域</p>
 * @method void setRegion(string $Region) 设置<p>地域</p>
 * @method integer getPortRiskCount() 获取<p>风险端口数</p>
 * @method void setPortRiskCount(integer $PortRiskCount) 设置<p>风险端口数</p>
 * @method string getLastScanTime() 获取<p>最近扫描时间</p>
 * @method void setLastScanTime(string $LastScanTime) 设置<p>最近扫描时间</p>
 * @method integer getIsRegionEip() 获取<p>是否为region eip<br>0 不为region eip，不能选择串行<br>1 为region eip 可以选择串行</p>
 * @method void setIsRegionEip(integer $IsRegionEip) 设置<p>是否为region eip<br>0 不为region eip，不能选择串行<br>1 为region eip 可以选择串行</p>
 * @method string getVpcId() 获取<p>EIP 所关联的VPC</p>
 * @method void setVpcId(string $VpcId) 设置<p>EIP 所关联的VPC</p>
 * @method integer getIsSerialRegion() 获取<p>0: 该地域暂未支持串行<br>1: 该用户未在该地域配置串行带宽<br>2: 该用户已在该地域配置串行带宽，可以开启串行开关</p><ol start="3"><li>该地域可以支持串行，但是未部署公共集群</li></ol>
 * @method void setIsSerialRegion(integer $IsSerialRegion) 设置<p>0: 该地域暂未支持串行<br>1: 该用户未在该地域配置串行带宽<br>2: 该用户已在该地域配置串行带宽，可以开启串行开关</p><ol start="3"><li>该地域可以支持串行，但是未部署公共集群</li></ol>
 * @method integer getIsPublicClb() 获取<p>0: 不是公网CLB 可以开启串行开关<br>1: 是公网CLB 不可以开启串行开关</p>
 * @method void setIsPublicClb(integer $IsPublicClb) 设置<p>0: 不是公网CLB 可以开启串行开关<br>1: 是公网CLB 不可以开启串行开关</p>
 * @method integer getEndpointBindEipNum() 获取<p>0: 开启开关时提示要创建私有连接。<br>1: 关闭该开关时提示删除私有连接。<br>如果大于 1: 关闭开关 、开启开关不需提示创建删除私有连接。</p>
 * @method void setEndpointBindEipNum(integer $EndpointBindEipNum) 设置<p>0: 开启开关时提示要创建私有连接。<br>1: 关闭该开关时提示删除私有连接。<br>如果大于 1: 关闭开关 、开启开关不需提示创建删除私有连接。</p>
 * @method string getScanMode() 获取<p>扫描深度</p>
 * @method void setScanMode(string $ScanMode) 设置<p>扫描深度</p>
 * @method integer getScanStatus() 获取<p>扫描状态</p>
 * @method void setScanStatus(integer $ScanStatus) 设置<p>扫描状态</p>
 * @method integer getStatus() 获取<p>开关状态<br>0 : 关闭<br>1 : 开启<br>2 : 开启中<br>3 : 关闭中<br>4 : 异常</p>
 * @method void setStatus(integer $Status) 设置<p>开关状态<br>0 : 关闭<br>1 : 开启<br>2 : 开启中<br>3 : 关闭中<br>4 : 异常</p>
 * @method string getEndpointId() 获取<p>私有连接ID</p>
 * @method void setEndpointId(string $EndpointId) 设置<p>私有连接ID</p>
 * @method string getEndpointIp() 获取<p>私有连接IP</p>
 * @method void setEndpointIp(string $EndpointIp) 设置<p>私有连接IP</p>
 * @method integer getSwitchMode() 获取<p>0 : 旁路<br>1 : 串行<br>2 : 正在模式切换</p>
 * @method void setSwitchMode(integer $SwitchMode) 设置<p>0 : 旁路<br>1 : 串行<br>2 : 正在模式切换</p>
 * @method integer getSwitchWeight() 获取<p>开关权重</p>
 * @method void setSwitchWeight(integer $SwitchWeight) 设置<p>开关权重</p>
 * @method string getDomain() 获取<p>域名化CLB的域名</p>
 * @method void setDomain(string $Domain) 设置<p>域名化CLB的域名</p>
 * @method integer getOverUsedStatus() 获取<p>IP超量状态</p>
 * @method void setOverUsedStatus(integer $OverUsedStatus) 设置<p>IP超量状态</p>
 * @method integer getSwitchSupportType() 获取<p>0 都不支持<br>1 支持旁路<br>2 支持串行<br>3 旁路串行都支持</p>
 * @method void setSwitchSupportType(integer $SwitchSupportType) 设置<p>0 都不支持<br>1 支持旁路<br>2 支持串行<br>3 旁路串行都支持</p>
 * @method integer getEipChecked() 获取<p>资产状态展示</p><p>枚举值：</p><ul><li>0： 资产状态未同步</li><li>1： 资产状态已同步</li></ul>
 * @method void setEipChecked(integer $EipChecked) 设置<p>资产状态展示</p><p>枚举值：</p><ul><li>0： 资产状态未同步</li><li>1： 资产状态已同步</li></ul>
 */
class EdgeIpInfo extends AbstractModel
{
    /**
     * @var string <p>公网IP</p>
     */
    public $PublicIp;

    /**
     * @var integer <p>公网 IP 类型 1 公网,2 弹性,3 弹性ipv6,4 anycastIP, 6 HighQualityEIP</p>
     */
    public $PublicIpType;

    /**
     * @var string <p>实例ID</p>
     */
    public $InstanceId;

    /**
     * @var string <p>实例名</p>
     */
    public $InstanceName;

    /**
     * @var string <p>内网IP</p>
     */
    public $IntranetIp;

    /**
     * @var string <p>资产类型</p>
     */
    public $AssetType;

    /**
     * @var string <p>地域</p>
     */
    public $Region;

    /**
     * @var integer <p>风险端口数</p>
     */
    public $PortRiskCount;

    /**
     * @var string <p>最近扫描时间</p>
     */
    public $LastScanTime;

    /**
     * @var integer <p>是否为region eip<br>0 不为region eip，不能选择串行<br>1 为region eip 可以选择串行</p>
     */
    public $IsRegionEip;

    /**
     * @var string <p>EIP 所关联的VPC</p>
     */
    public $VpcId;

    /**
     * @var integer <p>0: 该地域暂未支持串行<br>1: 该用户未在该地域配置串行带宽<br>2: 该用户已在该地域配置串行带宽，可以开启串行开关</p><ol start="3"><li>该地域可以支持串行，但是未部署公共集群</li></ol>
     */
    public $IsSerialRegion;

    /**
     * @var integer <p>0: 不是公网CLB 可以开启串行开关<br>1: 是公网CLB 不可以开启串行开关</p>
     */
    public $IsPublicClb;

    /**
     * @var integer <p>0: 开启开关时提示要创建私有连接。<br>1: 关闭该开关时提示删除私有连接。<br>如果大于 1: 关闭开关 、开启开关不需提示创建删除私有连接。</p>
     */
    public $EndpointBindEipNum;

    /**
     * @var string <p>扫描深度</p>
     */
    public $ScanMode;

    /**
     * @var integer <p>扫描状态</p>
     */
    public $ScanStatus;

    /**
     * @var integer <p>开关状态<br>0 : 关闭<br>1 : 开启<br>2 : 开启中<br>3 : 关闭中<br>4 : 异常</p>
     */
    public $Status;

    /**
     * @var string <p>私有连接ID</p>
     */
    public $EndpointId;

    /**
     * @var string <p>私有连接IP</p>
     */
    public $EndpointIp;

    /**
     * @var integer <p>0 : 旁路<br>1 : 串行<br>2 : 正在模式切换</p>
     */
    public $SwitchMode;

    /**
     * @var integer <p>开关权重</p>
     */
    public $SwitchWeight;

    /**
     * @var string <p>域名化CLB的域名</p>
     */
    public $Domain;

    /**
     * @var integer <p>IP超量状态</p>
     */
    public $OverUsedStatus;

    /**
     * @var integer <p>0 都不支持<br>1 支持旁路<br>2 支持串行<br>3 旁路串行都支持</p>
     */
    public $SwitchSupportType;

    /**
     * @var integer <p>资产状态展示</p><p>枚举值：</p><ul><li>0： 资产状态未同步</li><li>1： 资产状态已同步</li></ul>
     */
    public $EipChecked;

    /**
     * @param string $PublicIp <p>公网IP</p>
     * @param integer $PublicIpType <p>公网 IP 类型 1 公网,2 弹性,3 弹性ipv6,4 anycastIP, 6 HighQualityEIP</p>
     * @param string $InstanceId <p>实例ID</p>
     * @param string $InstanceName <p>实例名</p>
     * @param string $IntranetIp <p>内网IP</p>
     * @param string $AssetType <p>资产类型</p>
     * @param string $Region <p>地域</p>
     * @param integer $PortRiskCount <p>风险端口数</p>
     * @param string $LastScanTime <p>最近扫描时间</p>
     * @param integer $IsRegionEip <p>是否为region eip<br>0 不为region eip，不能选择串行<br>1 为region eip 可以选择串行</p>
     * @param string $VpcId <p>EIP 所关联的VPC</p>
     * @param integer $IsSerialRegion <p>0: 该地域暂未支持串行<br>1: 该用户未在该地域配置串行带宽<br>2: 该用户已在该地域配置串行带宽，可以开启串行开关</p><ol start="3"><li>该地域可以支持串行，但是未部署公共集群</li></ol>
     * @param integer $IsPublicClb <p>0: 不是公网CLB 可以开启串行开关<br>1: 是公网CLB 不可以开启串行开关</p>
     * @param integer $EndpointBindEipNum <p>0: 开启开关时提示要创建私有连接。<br>1: 关闭该开关时提示删除私有连接。<br>如果大于 1: 关闭开关 、开启开关不需提示创建删除私有连接。</p>
     * @param string $ScanMode <p>扫描深度</p>
     * @param integer $ScanStatus <p>扫描状态</p>
     * @param integer $Status <p>开关状态<br>0 : 关闭<br>1 : 开启<br>2 : 开启中<br>3 : 关闭中<br>4 : 异常</p>
     * @param string $EndpointId <p>私有连接ID</p>
     * @param string $EndpointIp <p>私有连接IP</p>
     * @param integer $SwitchMode <p>0 : 旁路<br>1 : 串行<br>2 : 正在模式切换</p>
     * @param integer $SwitchWeight <p>开关权重</p>
     * @param string $Domain <p>域名化CLB的域名</p>
     * @param integer $OverUsedStatus <p>IP超量状态</p>
     * @param integer $SwitchSupportType <p>0 都不支持<br>1 支持旁路<br>2 支持串行<br>3 旁路串行都支持</p>
     * @param integer $EipChecked <p>资产状态展示</p><p>枚举值：</p><ul><li>0： 资产状态未同步</li><li>1： 资产状态已同步</li></ul>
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
        if (array_key_exists("PublicIp",$param) and $param["PublicIp"] !== null) {
            $this->PublicIp = $param["PublicIp"];
        }

        if (array_key_exists("PublicIpType",$param) and $param["PublicIpType"] !== null) {
            $this->PublicIpType = $param["PublicIpType"];
        }

        if (array_key_exists("InstanceId",$param) and $param["InstanceId"] !== null) {
            $this->InstanceId = $param["InstanceId"];
        }

        if (array_key_exists("InstanceName",$param) and $param["InstanceName"] !== null) {
            $this->InstanceName = $param["InstanceName"];
        }

        if (array_key_exists("IntranetIp",$param) and $param["IntranetIp"] !== null) {
            $this->IntranetIp = $param["IntranetIp"];
        }

        if (array_key_exists("AssetType",$param) and $param["AssetType"] !== null) {
            $this->AssetType = $param["AssetType"];
        }

        if (array_key_exists("Region",$param) and $param["Region"] !== null) {
            $this->Region = $param["Region"];
        }

        if (array_key_exists("PortRiskCount",$param) and $param["PortRiskCount"] !== null) {
            $this->PortRiskCount = $param["PortRiskCount"];
        }

        if (array_key_exists("LastScanTime",$param) and $param["LastScanTime"] !== null) {
            $this->LastScanTime = $param["LastScanTime"];
        }

        if (array_key_exists("IsRegionEip",$param) and $param["IsRegionEip"] !== null) {
            $this->IsRegionEip = $param["IsRegionEip"];
        }

        if (array_key_exists("VpcId",$param) and $param["VpcId"] !== null) {
            $this->VpcId = $param["VpcId"];
        }

        if (array_key_exists("IsSerialRegion",$param) and $param["IsSerialRegion"] !== null) {
            $this->IsSerialRegion = $param["IsSerialRegion"];
        }

        if (array_key_exists("IsPublicClb",$param) and $param["IsPublicClb"] !== null) {
            $this->IsPublicClb = $param["IsPublicClb"];
        }

        if (array_key_exists("EndpointBindEipNum",$param) and $param["EndpointBindEipNum"] !== null) {
            $this->EndpointBindEipNum = $param["EndpointBindEipNum"];
        }

        if (array_key_exists("ScanMode",$param) and $param["ScanMode"] !== null) {
            $this->ScanMode = $param["ScanMode"];
        }

        if (array_key_exists("ScanStatus",$param) and $param["ScanStatus"] !== null) {
            $this->ScanStatus = $param["ScanStatus"];
        }

        if (array_key_exists("Status",$param) and $param["Status"] !== null) {
            $this->Status = $param["Status"];
        }

        if (array_key_exists("EndpointId",$param) and $param["EndpointId"] !== null) {
            $this->EndpointId = $param["EndpointId"];
        }

        if (array_key_exists("EndpointIp",$param) and $param["EndpointIp"] !== null) {
            $this->EndpointIp = $param["EndpointIp"];
        }

        if (array_key_exists("SwitchMode",$param) and $param["SwitchMode"] !== null) {
            $this->SwitchMode = $param["SwitchMode"];
        }

        if (array_key_exists("SwitchWeight",$param) and $param["SwitchWeight"] !== null) {
            $this->SwitchWeight = $param["SwitchWeight"];
        }

        if (array_key_exists("Domain",$param) and $param["Domain"] !== null) {
            $this->Domain = $param["Domain"];
        }

        if (array_key_exists("OverUsedStatus",$param) and $param["OverUsedStatus"] !== null) {
            $this->OverUsedStatus = $param["OverUsedStatus"];
        }

        if (array_key_exists("SwitchSupportType",$param) and $param["SwitchSupportType"] !== null) {
            $this->SwitchSupportType = $param["SwitchSupportType"];
        }

        if (array_key_exists("EipChecked",$param) and $param["EipChecked"] !== null) {
            $this->EipChecked = $param["EipChecked"];
        }
    }
}
