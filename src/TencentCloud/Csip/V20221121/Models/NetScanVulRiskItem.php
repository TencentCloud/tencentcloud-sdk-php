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
 * 漏洞风险信息
 *
 * @method string getInstanceType() 获取<p>资产类型</p>
 * @method void setInstanceType(string $InstanceType) 设置<p>资产类型</p>
 * @method string getInstanceId() 获取<p>实例ID</p>
 * @method void setInstanceId(string $InstanceId) 设置<p>实例ID</p>
 * @method string getInstanceName() 获取<p>实例名称</p>
 * @method void setInstanceName(string $InstanceName) 设置<p>实例名称</p>
 * @method string getFirstFindTime() 获取<p>首次发现时间</p>
 * @method void setFirstFindTime(string $FirstFindTime) 设置<p>首次发现时间</p>
 * @method string getLastFindTime() 获取<p>最近发现时间</p>
 * @method void setLastFindTime(string $LastFindTime) 设置<p>最近发现时间</p>
 * @method string getUin() 获取<p>云账号</p>
 * @method void setUin(string $Uin) 设置<p>云账号</p>
 * @method integer getAppid() 获取<p>appid</p>
 * @method void setAppid(integer $Appid) 设置<p>appid</p>
 * @method integer getStatus() 获取<p>处理状态</p>
 * @method void setStatus(integer $Status) 设置<p>处理状态</p>
 * @method string getVulName() 获取<p>漏洞名称</p>
 * @method void setVulName(string $VulName) 设置<p>漏洞名称</p>
 * @method string getVulUrl() 获取<p>漏洞地址</p>
 * @method void setVulUrl(string $VulUrl) 设置<p>漏洞地址</p>
 * @method string getAIJudge() 获取<p>AI研判</p>
 * @method void setAIJudge(string $AIJudge) 设置<p>AI研判</p>
 * @method string getVulDetail() 获取<p>漏洞详情</p>
 * @method void setVulDetail(string $VulDetail) 设置<p>漏洞详情</p>
 * @method string getRiskLevel() 获取<p>风险等级</p>
 * @method void setRiskLevel(string $RiskLevel) 设置<p>风险等级</p>
 * @method string getRiskId() 获取<p>风险ID</p>
 * @method void setRiskId(string $RiskId) 设置<p>风险ID</p>
 * @method integer getEmRiskId() 获取<p>EM风险ID</p>
 * @method void setEmRiskId(integer $EmRiskId) 设置<p>EM风险ID</p>
 * @method string getHost() 获取<p>主机信息，IP或域名</p>
 * @method void setHost(string $Host) 设置<p>主机信息，IP或域名</p>
 * @method integer getPort() 获取<p>端口</p>
 * @method void setPort(integer $Port) 设置<p>端口</p>
 * @method string getProvider() 获取<p>云厂商</p>
 * @method void setProvider(string $Provider) 设置<p>云厂商</p>
 * @method string getAssetTypeIconURL() 获取<p>资产类型图标</p>
 * @method void setAssetTypeIconURL(string $AssetTypeIconURL) 设置<p>资产类型图标</p>
 */
class NetScanVulRiskItem extends AbstractModel
{
    /**
     * @var string <p>资产类型</p>
     */
    public $InstanceType;

    /**
     * @var string <p>实例ID</p>
     */
    public $InstanceId;

    /**
     * @var string <p>实例名称</p>
     */
    public $InstanceName;

    /**
     * @var string <p>首次发现时间</p>
     */
    public $FirstFindTime;

    /**
     * @var string <p>最近发现时间</p>
     */
    public $LastFindTime;

    /**
     * @var string <p>云账号</p>
     */
    public $Uin;

    /**
     * @var integer <p>appid</p>
     */
    public $Appid;

    /**
     * @var integer <p>处理状态</p>
     */
    public $Status;

    /**
     * @var string <p>漏洞名称</p>
     */
    public $VulName;

    /**
     * @var string <p>漏洞地址</p>
     */
    public $VulUrl;

    /**
     * @var string <p>AI研判</p>
     */
    public $AIJudge;

    /**
     * @var string <p>漏洞详情</p>
     */
    public $VulDetail;

    /**
     * @var string <p>风险等级</p>
     */
    public $RiskLevel;

    /**
     * @var string <p>风险ID</p>
     */
    public $RiskId;

    /**
     * @var integer <p>EM风险ID</p>
     */
    public $EmRiskId;

    /**
     * @var string <p>主机信息，IP或域名</p>
     */
    public $Host;

    /**
     * @var integer <p>端口</p>
     */
    public $Port;

    /**
     * @var string <p>云厂商</p>
     */
    public $Provider;

    /**
     * @var string <p>资产类型图标</p>
     */
    public $AssetTypeIconURL;

    /**
     * @param string $InstanceType <p>资产类型</p>
     * @param string $InstanceId <p>实例ID</p>
     * @param string $InstanceName <p>实例名称</p>
     * @param string $FirstFindTime <p>首次发现时间</p>
     * @param string $LastFindTime <p>最近发现时间</p>
     * @param string $Uin <p>云账号</p>
     * @param integer $Appid <p>appid</p>
     * @param integer $Status <p>处理状态</p>
     * @param string $VulName <p>漏洞名称</p>
     * @param string $VulUrl <p>漏洞地址</p>
     * @param string $AIJudge <p>AI研判</p>
     * @param string $VulDetail <p>漏洞详情</p>
     * @param string $RiskLevel <p>风险等级</p>
     * @param string $RiskId <p>风险ID</p>
     * @param integer $EmRiskId <p>EM风险ID</p>
     * @param string $Host <p>主机信息，IP或域名</p>
     * @param integer $Port <p>端口</p>
     * @param string $Provider <p>云厂商</p>
     * @param string $AssetTypeIconURL <p>资产类型图标</p>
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
        if (array_key_exists("InstanceType",$param) and $param["InstanceType"] !== null) {
            $this->InstanceType = $param["InstanceType"];
        }

        if (array_key_exists("InstanceId",$param) and $param["InstanceId"] !== null) {
            $this->InstanceId = $param["InstanceId"];
        }

        if (array_key_exists("InstanceName",$param) and $param["InstanceName"] !== null) {
            $this->InstanceName = $param["InstanceName"];
        }

        if (array_key_exists("FirstFindTime",$param) and $param["FirstFindTime"] !== null) {
            $this->FirstFindTime = $param["FirstFindTime"];
        }

        if (array_key_exists("LastFindTime",$param) and $param["LastFindTime"] !== null) {
            $this->LastFindTime = $param["LastFindTime"];
        }

        if (array_key_exists("Uin",$param) and $param["Uin"] !== null) {
            $this->Uin = $param["Uin"];
        }

        if (array_key_exists("Appid",$param) and $param["Appid"] !== null) {
            $this->Appid = $param["Appid"];
        }

        if (array_key_exists("Status",$param) and $param["Status"] !== null) {
            $this->Status = $param["Status"];
        }

        if (array_key_exists("VulName",$param) and $param["VulName"] !== null) {
            $this->VulName = $param["VulName"];
        }

        if (array_key_exists("VulUrl",$param) and $param["VulUrl"] !== null) {
            $this->VulUrl = $param["VulUrl"];
        }

        if (array_key_exists("AIJudge",$param) and $param["AIJudge"] !== null) {
            $this->AIJudge = $param["AIJudge"];
        }

        if (array_key_exists("VulDetail",$param) and $param["VulDetail"] !== null) {
            $this->VulDetail = $param["VulDetail"];
        }

        if (array_key_exists("RiskLevel",$param) and $param["RiskLevel"] !== null) {
            $this->RiskLevel = $param["RiskLevel"];
        }

        if (array_key_exists("RiskId",$param) and $param["RiskId"] !== null) {
            $this->RiskId = $param["RiskId"];
        }

        if (array_key_exists("EmRiskId",$param) and $param["EmRiskId"] !== null) {
            $this->EmRiskId = $param["EmRiskId"];
        }

        if (array_key_exists("Host",$param) and $param["Host"] !== null) {
            $this->Host = $param["Host"];
        }

        if (array_key_exists("Port",$param) and $param["Port"] !== null) {
            $this->Port = $param["Port"];
        }

        if (array_key_exists("Provider",$param) and $param["Provider"] !== null) {
            $this->Provider = $param["Provider"];
        }

        if (array_key_exists("AssetTypeIconURL",$param) and $param["AssetTypeIconURL"] !== null) {
            $this->AssetTypeIconURL = $param["AssetTypeIconURL"];
        }
    }
}
