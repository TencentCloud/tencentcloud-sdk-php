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
namespace TencentCloud\Bh\V20230418\Models;
use TencentCloud\Common\AbstractModel;

/**
 * SearchSession请求参数结构体
 *
 * @method string getPrivateIp() 获取<p>内部Ip</p>
 * @method void setPrivateIp(string $PrivateIp) 设置<p>内部Ip</p>
 * @method string getPublicIp() 获取<p>外部Ip</p>
 * @method void setPublicIp(string $PublicIp) 设置<p>外部Ip</p>
 * @method string getUserName() 获取<p>用户名，长度不超过20</p>
 * @method void setUserName(string $UserName) 设置<p>用户名，长度不超过20</p>
 * @method string getAccount() 获取<p>账号，长度不超过64</p>
 * @method void setAccount(string $Account) 设置<p>账号，长度不超过64</p>
 * @method string getFromIp() 获取<p>来源Ip</p>
 * @method void setFromIp(string $FromIp) 设置<p>来源Ip</p>
 * @method string getStartTime() 获取<p>搜索区间的开始时间。若入参是Id，则非必传，否则为必传。</p>
 * @method void setStartTime(string $StartTime) 设置<p>搜索区间的开始时间。若入参是Id，则非必传，否则为必传。</p>
 * @method string getEndTime() 获取<p>搜索区间的结束时间</p>
 * @method void setEndTime(string $EndTime) 设置<p>搜索区间的结束时间</p>
 * @method integer getKind() 获取<p>会话协议类型，只能是1、2、3或4 对应关系为1-tui 2-gui 3-file 4-数据库。若入参是Id，则非必传，否则为必传。</p>
 * @method void setKind(integer $Kind) 设置<p>会话协议类型，只能是1、2、3或4 对应关系为1-tui 2-gui 3-file 4-数据库。若入参是Id，则非必传，否则为必传。</p>
 * @method integer getOffset() 获取<p>偏移量</p>
 * @method void setOffset(integer $Offset) 设置<p>偏移量</p>
 * @method integer getLimit() 获取<p>分页的页内记录数，默认为20，最大200</p>
 * @method void setLimit(integer $Limit) 设置<p>分页的页内记录数，默认为20，最大200</p>
 * @method string getRealName() 获取<p>姓名，长度不超过20</p>
 * @method void setRealName(string $RealName) 设置<p>姓名，长度不超过20</p>
 * @method string getDeviceName() 获取<p>主机名，长度不超过64</p>
 * @method void setDeviceName(string $DeviceName) 设置<p>主机名，长度不超过64</p>
 * @method integer getStatus() 获取<p>状态，1为活跃，2为结束，3为强制离线，4为其他错误，5暂停会话</p>
 * @method void setStatus(integer $Status) 设置<p>状态，1为活跃，2为结束，3为强制离线，4为其他错误，5暂停会话</p>
 * @method array getStatusSet() 获取<p>状态，1为活跃，2为结束，3为强制离线</p>
 * @method void setStatusSet(array $StatusSet) 设置<p>状态，1为活跃，2为结束，3为强制离线</p>
 * @method string getId() 获取<p>会话Id</p><p>若该字段有设置值，则其他入参字段不作为搜索依据，仅按照入参Id作为过滤条件搜索会话</p>
 * @method void setId(string $Id) 设置<p>会话Id</p><p>若该字段有设置值，则其他入参字段不作为搜索依据，仅按照入参Id作为过滤条件搜索会话</p>
 * @method array getAppAssetKindSet() 获取<p>应用资产类型, 1-web</p>
 * @method void setAppAssetKindSet(array $AppAssetKindSet) 设置<p>应用资产类型, 1-web</p>
 * @method string getAppAssetUrl() 获取<p>应用资产Url</p>
 * @method void setAppAssetUrl(string $AppAssetUrl) 设置<p>应用资产Url</p>
 * @method string getDeviceKind() 获取<p>资产类型</p>
 * @method void setDeviceKind(string $DeviceKind) 设置<p>资产类型</p>
 * @method array getDeviceKindSet() 获取<p>资产类型 Linux, EKS,TKE</p>
 * @method void setDeviceKindSet(array $DeviceKindSet) 设置<p>资产类型 Linux, EKS,TKE</p>
 */
class SearchSessionRequest extends AbstractModel
{
    /**
     * @var string <p>内部Ip</p>
     */
    public $PrivateIp;

    /**
     * @var string <p>外部Ip</p>
     */
    public $PublicIp;

    /**
     * @var string <p>用户名，长度不超过20</p>
     */
    public $UserName;

    /**
     * @var string <p>账号，长度不超过64</p>
     */
    public $Account;

    /**
     * @var string <p>来源Ip</p>
     */
    public $FromIp;

    /**
     * @var string <p>搜索区间的开始时间。若入参是Id，则非必传，否则为必传。</p>
     */
    public $StartTime;

    /**
     * @var string <p>搜索区间的结束时间</p>
     */
    public $EndTime;

    /**
     * @var integer <p>会话协议类型，只能是1、2、3或4 对应关系为1-tui 2-gui 3-file 4-数据库。若入参是Id，则非必传，否则为必传。</p>
     */
    public $Kind;

    /**
     * @var integer <p>偏移量</p>
     */
    public $Offset;

    /**
     * @var integer <p>分页的页内记录数，默认为20，最大200</p>
     */
    public $Limit;

    /**
     * @var string <p>姓名，长度不超过20</p>
     */
    public $RealName;

    /**
     * @var string <p>主机名，长度不超过64</p>
     */
    public $DeviceName;

    /**
     * @var integer <p>状态，1为活跃，2为结束，3为强制离线，4为其他错误，5暂停会话</p>
     */
    public $Status;

    /**
     * @var array <p>状态，1为活跃，2为结束，3为强制离线</p>
     */
    public $StatusSet;

    /**
     * @var string <p>会话Id</p><p>若该字段有设置值，则其他入参字段不作为搜索依据，仅按照入参Id作为过滤条件搜索会话</p>
     */
    public $Id;

    /**
     * @var array <p>应用资产类型, 1-web</p>
     */
    public $AppAssetKindSet;

    /**
     * @var string <p>应用资产Url</p>
     */
    public $AppAssetUrl;

    /**
     * @var string <p>资产类型</p>
     */
    public $DeviceKind;

    /**
     * @var array <p>资产类型 Linux, EKS,TKE</p>
     */
    public $DeviceKindSet;

    /**
     * @param string $PrivateIp <p>内部Ip</p>
     * @param string $PublicIp <p>外部Ip</p>
     * @param string $UserName <p>用户名，长度不超过20</p>
     * @param string $Account <p>账号，长度不超过64</p>
     * @param string $FromIp <p>来源Ip</p>
     * @param string $StartTime <p>搜索区间的开始时间。若入参是Id，则非必传，否则为必传。</p>
     * @param string $EndTime <p>搜索区间的结束时间</p>
     * @param integer $Kind <p>会话协议类型，只能是1、2、3或4 对应关系为1-tui 2-gui 3-file 4-数据库。若入参是Id，则非必传，否则为必传。</p>
     * @param integer $Offset <p>偏移量</p>
     * @param integer $Limit <p>分页的页内记录数，默认为20，最大200</p>
     * @param string $RealName <p>姓名，长度不超过20</p>
     * @param string $DeviceName <p>主机名，长度不超过64</p>
     * @param integer $Status <p>状态，1为活跃，2为结束，3为强制离线，4为其他错误，5暂停会话</p>
     * @param array $StatusSet <p>状态，1为活跃，2为结束，3为强制离线</p>
     * @param string $Id <p>会话Id</p><p>若该字段有设置值，则其他入参字段不作为搜索依据，仅按照入参Id作为过滤条件搜索会话</p>
     * @param array $AppAssetKindSet <p>应用资产类型, 1-web</p>
     * @param string $AppAssetUrl <p>应用资产Url</p>
     * @param string $DeviceKind <p>资产类型</p>
     * @param array $DeviceKindSet <p>资产类型 Linux, EKS,TKE</p>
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
        if (array_key_exists("PrivateIp",$param) and $param["PrivateIp"] !== null) {
            $this->PrivateIp = $param["PrivateIp"];
        }

        if (array_key_exists("PublicIp",$param) and $param["PublicIp"] !== null) {
            $this->PublicIp = $param["PublicIp"];
        }

        if (array_key_exists("UserName",$param) and $param["UserName"] !== null) {
            $this->UserName = $param["UserName"];
        }

        if (array_key_exists("Account",$param) and $param["Account"] !== null) {
            $this->Account = $param["Account"];
        }

        if (array_key_exists("FromIp",$param) and $param["FromIp"] !== null) {
            $this->FromIp = $param["FromIp"];
        }

        if (array_key_exists("StartTime",$param) and $param["StartTime"] !== null) {
            $this->StartTime = $param["StartTime"];
        }

        if (array_key_exists("EndTime",$param) and $param["EndTime"] !== null) {
            $this->EndTime = $param["EndTime"];
        }

        if (array_key_exists("Kind",$param) and $param["Kind"] !== null) {
            $this->Kind = $param["Kind"];
        }

        if (array_key_exists("Offset",$param) and $param["Offset"] !== null) {
            $this->Offset = $param["Offset"];
        }

        if (array_key_exists("Limit",$param) and $param["Limit"] !== null) {
            $this->Limit = $param["Limit"];
        }

        if (array_key_exists("RealName",$param) and $param["RealName"] !== null) {
            $this->RealName = $param["RealName"];
        }

        if (array_key_exists("DeviceName",$param) and $param["DeviceName"] !== null) {
            $this->DeviceName = $param["DeviceName"];
        }

        if (array_key_exists("Status",$param) and $param["Status"] !== null) {
            $this->Status = $param["Status"];
        }

        if (array_key_exists("StatusSet",$param) and $param["StatusSet"] !== null) {
            $this->StatusSet = $param["StatusSet"];
        }

        if (array_key_exists("Id",$param) and $param["Id"] !== null) {
            $this->Id = $param["Id"];
        }

        if (array_key_exists("AppAssetKindSet",$param) and $param["AppAssetKindSet"] !== null) {
            $this->AppAssetKindSet = $param["AppAssetKindSet"];
        }

        if (array_key_exists("AppAssetUrl",$param) and $param["AppAssetUrl"] !== null) {
            $this->AppAssetUrl = $param["AppAssetUrl"];
        }

        if (array_key_exists("DeviceKind",$param) and $param["DeviceKind"] !== null) {
            $this->DeviceKind = $param["DeviceKind"];
        }

        if (array_key_exists("DeviceKindSet",$param) and $param["DeviceKindSet"] !== null) {
            $this->DeviceKindSet = $param["DeviceKindSet"];
        }
    }
}
