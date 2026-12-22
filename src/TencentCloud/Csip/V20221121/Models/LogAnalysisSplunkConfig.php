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
 * splunk投递目标的配置
 *
 * @method integer getNetworkType() 获取<p>网络类型：1内网，2公网</p>
 * @method void setNetworkType(integer $NetworkType) 设置<p>网络类型：1内网，2公网</p>
 * @method integer getServiceType() 获取<p>服务类型：1clb，2cvm，3云联网，4专线网关</p>
 * @method void setServiceType(integer $ServiceType) 设置<p>服务类型：1clb，2cvm，3云联网，4专线网关</p>
 * @method string getHECIp() 获取<p>目的账号侧HEC的clbVip或外网HEC IP</p>
 * @method void setHECIp(string $HECIp) 设置<p>目的账号侧HEC的clbVip或外网HEC IP</p>
 * @method integer getHECPort() 获取<p>目的账号侧HEC端口</p>
 * @method void setHECPort(integer $HECPort) 设置<p>目的账号侧HEC端口</p>
 * @method string getHECToken() 获取<p>HEC Token</p>
 * @method void setHECToken(string $HECToken) 设置<p>HEC Token</p>
 * @method string getCustomUri() 获取<p>自定义 URI</p>
 * @method void setCustomUri(string $CustomUri) 设置<p>自定义 URI</p>
 * @method string getSourceType() 获取<p>来源类型</p>
 * @method void setSourceType(string $SourceType) 设置<p>来源类型</p>
 * @method string getIndexName() 获取<p>索引名称</p>
 * @method void setIndexName(string $IndexName) 设置<p>索引名称</p>
 * @method string getSPLUNKUin() 获取<p>目的账号 UIN</p>
 * @method void setSPLUNKUin(string $SPLUNKUin) 设置<p>目的账号 UIN</p>
 * @method string getRegion() 获取<p>地域</p>
 * @method void setRegion(string $Region) 设置<p>地域</p>
 * @method string getZone() 获取<p>地域</p>
 * @method void setZone(string $Zone) 设置<p>地域</p>
 * @method string getAz() 获取<p>可用区</p>
 * @method void setAz(string $Az) 设置<p>可用区</p>
 * @method string getVpcId() 获取<p>所属网络</p>
 * @method void setVpcId(string $VpcId) 设置<p>所属网络</p>
 * @method integer getInstanceStatus() 获取<p>投递状态，1：健康，2：告警，3：异常</p>
 * @method void setInstanceStatus(integer $InstanceStatus) 设置<p>投递状态，1：健康，2：告警，3：异常</p>
 * @method integer getAuthType() 获取<p>认证方式：0空，1ssl</p>
 * @method void setAuthType(integer $AuthType) 设置<p>认证方式：0空，1ssl</p>
 * @method integer getEnableIndexer() 获取<p>是否启用索引器：0/1</p>
 * @method void setEnableIndexer(integer $EnableIndexer) 设置<p>是否启用索引器：0/1</p>
 * @method string getSource() 获取<p>数据来源</p>
 * @method void setSource(string $Source) 设置<p>数据来源</p>
 */
class LogAnalysisSplunkConfig extends AbstractModel
{
    /**
     * @var integer <p>网络类型：1内网，2公网</p>
     */
    public $NetworkType;

    /**
     * @var integer <p>服务类型：1clb，2cvm，3云联网，4专线网关</p>
     */
    public $ServiceType;

    /**
     * @var string <p>目的账号侧HEC的clbVip或外网HEC IP</p>
     */
    public $HECIp;

    /**
     * @var integer <p>目的账号侧HEC端口</p>
     */
    public $HECPort;

    /**
     * @var string <p>HEC Token</p>
     */
    public $HECToken;

    /**
     * @var string <p>自定义 URI</p>
     */
    public $CustomUri;

    /**
     * @var string <p>来源类型</p>
     */
    public $SourceType;

    /**
     * @var string <p>索引名称</p>
     */
    public $IndexName;

    /**
     * @var string <p>目的账号 UIN</p>
     */
    public $SPLUNKUin;

    /**
     * @var string <p>地域</p>
     */
    public $Region;

    /**
     * @var string <p>地域</p>
     */
    public $Zone;

    /**
     * @var string <p>可用区</p>
     */
    public $Az;

    /**
     * @var string <p>所属网络</p>
     */
    public $VpcId;

    /**
     * @var integer <p>投递状态，1：健康，2：告警，3：异常</p>
     */
    public $InstanceStatus;

    /**
     * @var integer <p>认证方式：0空，1ssl</p>
     */
    public $AuthType;

    /**
     * @var integer <p>是否启用索引器：0/1</p>
     */
    public $EnableIndexer;

    /**
     * @var string <p>数据来源</p>
     */
    public $Source;

    /**
     * @param integer $NetworkType <p>网络类型：1内网，2公网</p>
     * @param integer $ServiceType <p>服务类型：1clb，2cvm，3云联网，4专线网关</p>
     * @param string $HECIp <p>目的账号侧HEC的clbVip或外网HEC IP</p>
     * @param integer $HECPort <p>目的账号侧HEC端口</p>
     * @param string $HECToken <p>HEC Token</p>
     * @param string $CustomUri <p>自定义 URI</p>
     * @param string $SourceType <p>来源类型</p>
     * @param string $IndexName <p>索引名称</p>
     * @param string $SPLUNKUin <p>目的账号 UIN</p>
     * @param string $Region <p>地域</p>
     * @param string $Zone <p>地域</p>
     * @param string $Az <p>可用区</p>
     * @param string $VpcId <p>所属网络</p>
     * @param integer $InstanceStatus <p>投递状态，1：健康，2：告警，3：异常</p>
     * @param integer $AuthType <p>认证方式：0空，1ssl</p>
     * @param integer $EnableIndexer <p>是否启用索引器：0/1</p>
     * @param string $Source <p>数据来源</p>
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
        if (array_key_exists("NetworkType",$param) and $param["NetworkType"] !== null) {
            $this->NetworkType = $param["NetworkType"];
        }

        if (array_key_exists("ServiceType",$param) and $param["ServiceType"] !== null) {
            $this->ServiceType = $param["ServiceType"];
        }

        if (array_key_exists("HECIp",$param) and $param["HECIp"] !== null) {
            $this->HECIp = $param["HECIp"];
        }

        if (array_key_exists("HECPort",$param) and $param["HECPort"] !== null) {
            $this->HECPort = $param["HECPort"];
        }

        if (array_key_exists("HECToken",$param) and $param["HECToken"] !== null) {
            $this->HECToken = $param["HECToken"];
        }

        if (array_key_exists("CustomUri",$param) and $param["CustomUri"] !== null) {
            $this->CustomUri = $param["CustomUri"];
        }

        if (array_key_exists("SourceType",$param) and $param["SourceType"] !== null) {
            $this->SourceType = $param["SourceType"];
        }

        if (array_key_exists("IndexName",$param) and $param["IndexName"] !== null) {
            $this->IndexName = $param["IndexName"];
        }

        if (array_key_exists("SPLUNKUin",$param) and $param["SPLUNKUin"] !== null) {
            $this->SPLUNKUin = $param["SPLUNKUin"];
        }

        if (array_key_exists("Region",$param) and $param["Region"] !== null) {
            $this->Region = $param["Region"];
        }

        if (array_key_exists("Zone",$param) and $param["Zone"] !== null) {
            $this->Zone = $param["Zone"];
        }

        if (array_key_exists("Az",$param) and $param["Az"] !== null) {
            $this->Az = $param["Az"];
        }

        if (array_key_exists("VpcId",$param) and $param["VpcId"] !== null) {
            $this->VpcId = $param["VpcId"];
        }

        if (array_key_exists("InstanceStatus",$param) and $param["InstanceStatus"] !== null) {
            $this->InstanceStatus = $param["InstanceStatus"];
        }

        if (array_key_exists("AuthType",$param) and $param["AuthType"] !== null) {
            $this->AuthType = $param["AuthType"];
        }

        if (array_key_exists("EnableIndexer",$param) and $param["EnableIndexer"] !== null) {
            $this->EnableIndexer = $param["EnableIndexer"];
        }

        if (array_key_exists("Source",$param) and $param["Source"] !== null) {
            $this->Source = $param["Source"];
        }
    }
}
