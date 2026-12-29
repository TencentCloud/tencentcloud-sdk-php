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
namespace TencentCloud\Tse\V20201207\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 云原生API网关配置信息。
 *
 * @method string getConsoleType() 获取<p>控制台类型。</p>
 * @method void setConsoleType(string $ConsoleType) 设置<p>控制台类型。</p>
 * @method string getHttpUrl() 获取<p>HTTP链接地址。</p>
 * @method void setHttpUrl(string $HttpUrl) 设置<p>HTTP链接地址。</p>
 * @method string getHttpsUrl() 获取<p>HTTPS链接地址。</p>
 * @method void setHttpsUrl(string $HttpsUrl) 设置<p>HTTPS链接地址。</p>
 * @method string getNetType() 获取<p>网络类型, Open|Internal。</p>
 * @method void setNetType(string $NetType) 设置<p>网络类型, Open|Internal。</p>
 * @method string getAdminUser() 获取<p>管理员用户名。</p>
 * @method void setAdminUser(string $AdminUser) 设置<p>管理员用户名。</p>
 * @method string getAdminPassword() 获取<p>管理员密码。</p>
 * @method void setAdminPassword(string $AdminPassword) 设置<p>管理员密码。</p>
 * @method string getStatus() 获取<p>网络状态, Open|Closed|Updating</p>
 * @method void setStatus(string $Status) 设置<p>网络状态, Open|Closed|Updating</p>
 * @method NetworkAccessControl getAccessControl() 获取<p>网络访问策略</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setAccessControl(NetworkAccessControl $AccessControl) 设置<p>网络访问策略</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getSubnetId() 获取<p>内网子网 ID</p>
 * @method void setSubnetId(string $SubnetId) 设置<p>内网子网 ID</p>
 * @method string getVpcId() 获取<p>内网VPC ID</p>
 * @method void setVpcId(string $VpcId) 设置<p>内网VPC ID</p>
 * @method string getDescription() 获取<p>负载均衡的描述</p>
 * @method void setDescription(string $Description) 设置<p>负载均衡的描述</p>
 * @method string getSlaType() 获取<p>负载均衡的规格类型</p>
 * @method void setSlaType(string $SlaType) 设置<p>负载均衡的规格类型</p>
 * @method string getSlaName() 获取<p>clb规格名称</p>
 * @method void setSlaName(string $SlaName) 设置<p>clb规格名称</p>
 * @method string getVip() 获取<p>clb vip</p>
 * @method void setVip(string $Vip) 设置<p>clb vip</p>
 * @method integer getInternetMaxBandwidthOut() 获取<p>带宽</p>
 * @method void setInternetMaxBandwidthOut(integer $InternetMaxBandwidthOut) 设置<p>带宽</p>
 * @method boolean getMultiZoneFlag() 获取<p>是否多可用区</p>
 * @method void setMultiZoneFlag(boolean $MultiZoneFlag) 设置<p>是否多可用区</p>
 * @method string getMasterZoneId() 获取<p>主可用区</p>
 * @method void setMasterZoneId(string $MasterZoneId) 设置<p>主可用区</p>
 * @method string getSlaveZoneId() 获取<p>备可用区</p>
 * @method void setSlaveZoneId(string $SlaveZoneId) 设置<p>备可用区</p>
 * @method string getMasterZoneName() 获取<p>主可用区名称</p>
 * @method void setMasterZoneName(string $MasterZoneName) 设置<p>主可用区名称</p>
 * @method string getSlaveZoneName() 获取<p>备可用区名称</p>
 * @method void setSlaveZoneName(string $SlaveZoneName) 设置<p>备可用区名称</p>
 * @method string getNetworkId() 获取<p>网络 id</p>
 * @method void setNetworkId(string $NetworkId) 设置<p>网络 id</p>
 * @method boolean getIPV6FullChain() 获取<p>是否为新 ipv6 CLB</p>
 * @method void setIPV6FullChain(boolean $IPV6FullChain) 设置<p>是否为新 ipv6 CLB</p>
 * @method string getCustomizedConfigContent() 获取<p>负载均衡个性化配置内容</p>
 * @method void setCustomizedConfigContent(string $CustomizedConfigContent) 设置<p>负载均衡个性化配置内容</p>
 * @method boolean getForceHTTPSRedirect() 获取<p>是否开启了HTTPS强制跳转</p>
 * @method void setForceHTTPSRedirect(boolean $ForceHTTPSRedirect) 设置<p>是否开启了HTTPS强制跳转</p>
 * @method string getForceHTTPSRedirectTaskStatus() 获取<p>HTTPS强制跳转任务的状态</p><p>枚举值：</p><ul><li>Finished： 任务完成</li><li>Updating： 任务更新中</li><li>Failed： 任务失败</li></ul>
 * @method void setForceHTTPSRedirectTaskStatus(string $ForceHTTPSRedirectTaskStatus) 设置<p>HTTPS强制跳转任务的状态</p><p>枚举值：</p><ul><li>Finished： 任务完成</li><li>Updating： 任务更新中</li><li>Failed： 任务失败</li></ul>
 * @method boolean getForceHTTPSRedirectConfigurable() 获取<p>能否配置HTTPS强制跳转</p>
 * @method void setForceHTTPSRedirectConfigurable(boolean $ForceHTTPSRedirectConfigurable) 设置<p>能否配置HTTPS强制跳转</p>
 * @method string getCloudFirewallEndPointId() 获取<p>云防火墙终端节点 ID，空表示未绑定。只在公网 IPv4 上回显 ACL，不查询 CLB。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setCloudFirewallEndPointId(string $CloudFirewallEndPointId) 设置<p>云防火墙终端节点 ID，空表示未绑定。只在公网 IPv4 上回显 ACL，不查询 CLB。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getCloudFirewallEndPointServiceId() 获取<p>云防火墙终端节点服务 ID，空表示未绑定。只在公网 IPv4 上回显 ACL，不查询 CLB。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setCloudFirewallEndPointServiceId(string $CloudFirewallEndPointServiceId) 设置<p>云防火墙终端节点服务 ID，空表示未绑定。只在公网 IPv4 上回显 ACL，不查询 CLB。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getLoadBalancerType() 获取<p>内网 CLB 类型：L4 / L7（ResolveAclLoadBalancerType 权威口径）</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setLoadBalancerType(string $LoadBalancerType) 设置<p>内网 CLB 类型：L4 / L7（ResolveAclLoadBalancerType 权威口径）</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method boolean getLoadBalancerTypeEditable() 获取<p>是否可切换类型（云梯=false、状态非 Open=false）</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setLoadBalancerTypeEditable(boolean $LoadBalancerTypeEditable) 设置<p>是否可切换类型（云梯=false、状态非 Open=false）</p>
注意：此字段可能返回 null，表示取不到有效值。
 */
class CloudNativeAPIGatewayConfig extends AbstractModel
{
    /**
     * @var string <p>控制台类型。</p>
     */
    public $ConsoleType;

    /**
     * @var string <p>HTTP链接地址。</p>
     */
    public $HttpUrl;

    /**
     * @var string <p>HTTPS链接地址。</p>
     */
    public $HttpsUrl;

    /**
     * @var string <p>网络类型, Open|Internal。</p>
     */
    public $NetType;

    /**
     * @var string <p>管理员用户名。</p>
     */
    public $AdminUser;

    /**
     * @var string <p>管理员密码。</p>
     */
    public $AdminPassword;

    /**
     * @var string <p>网络状态, Open|Closed|Updating</p>
     */
    public $Status;

    /**
     * @var NetworkAccessControl <p>网络访问策略</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $AccessControl;

    /**
     * @var string <p>内网子网 ID</p>
     */
    public $SubnetId;

    /**
     * @var string <p>内网VPC ID</p>
     */
    public $VpcId;

    /**
     * @var string <p>负载均衡的描述</p>
     */
    public $Description;

    /**
     * @var string <p>负载均衡的规格类型</p>
     */
    public $SlaType;

    /**
     * @var string <p>clb规格名称</p>
     */
    public $SlaName;

    /**
     * @var string <p>clb vip</p>
     */
    public $Vip;

    /**
     * @var integer <p>带宽</p>
     */
    public $InternetMaxBandwidthOut;

    /**
     * @var boolean <p>是否多可用区</p>
     */
    public $MultiZoneFlag;

    /**
     * @var string <p>主可用区</p>
     */
    public $MasterZoneId;

    /**
     * @var string <p>备可用区</p>
     */
    public $SlaveZoneId;

    /**
     * @var string <p>主可用区名称</p>
     */
    public $MasterZoneName;

    /**
     * @var string <p>备可用区名称</p>
     */
    public $SlaveZoneName;

    /**
     * @var string <p>网络 id</p>
     */
    public $NetworkId;

    /**
     * @var boolean <p>是否为新 ipv6 CLB</p>
     */
    public $IPV6FullChain;

    /**
     * @var string <p>负载均衡个性化配置内容</p>
     */
    public $CustomizedConfigContent;

    /**
     * @var boolean <p>是否开启了HTTPS强制跳转</p>
     */
    public $ForceHTTPSRedirect;

    /**
     * @var string <p>HTTPS强制跳转任务的状态</p><p>枚举值：</p><ul><li>Finished： 任务完成</li><li>Updating： 任务更新中</li><li>Failed： 任务失败</li></ul>
     */
    public $ForceHTTPSRedirectTaskStatus;

    /**
     * @var boolean <p>能否配置HTTPS强制跳转</p>
     */
    public $ForceHTTPSRedirectConfigurable;

    /**
     * @var string <p>云防火墙终端节点 ID，空表示未绑定。只在公网 IPv4 上回显 ACL，不查询 CLB。</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $CloudFirewallEndPointId;

    /**
     * @var string <p>云防火墙终端节点服务 ID，空表示未绑定。只在公网 IPv4 上回显 ACL，不查询 CLB。</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $CloudFirewallEndPointServiceId;

    /**
     * @var string <p>内网 CLB 类型：L4 / L7（ResolveAclLoadBalancerType 权威口径）</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $LoadBalancerType;

    /**
     * @var boolean <p>是否可切换类型（云梯=false、状态非 Open=false）</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $LoadBalancerTypeEditable;

    /**
     * @param string $ConsoleType <p>控制台类型。</p>
     * @param string $HttpUrl <p>HTTP链接地址。</p>
     * @param string $HttpsUrl <p>HTTPS链接地址。</p>
     * @param string $NetType <p>网络类型, Open|Internal。</p>
     * @param string $AdminUser <p>管理员用户名。</p>
     * @param string $AdminPassword <p>管理员密码。</p>
     * @param string $Status <p>网络状态, Open|Closed|Updating</p>
     * @param NetworkAccessControl $AccessControl <p>网络访问策略</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $SubnetId <p>内网子网 ID</p>
     * @param string $VpcId <p>内网VPC ID</p>
     * @param string $Description <p>负载均衡的描述</p>
     * @param string $SlaType <p>负载均衡的规格类型</p>
     * @param string $SlaName <p>clb规格名称</p>
     * @param string $Vip <p>clb vip</p>
     * @param integer $InternetMaxBandwidthOut <p>带宽</p>
     * @param boolean $MultiZoneFlag <p>是否多可用区</p>
     * @param string $MasterZoneId <p>主可用区</p>
     * @param string $SlaveZoneId <p>备可用区</p>
     * @param string $MasterZoneName <p>主可用区名称</p>
     * @param string $SlaveZoneName <p>备可用区名称</p>
     * @param string $NetworkId <p>网络 id</p>
     * @param boolean $IPV6FullChain <p>是否为新 ipv6 CLB</p>
     * @param string $CustomizedConfigContent <p>负载均衡个性化配置内容</p>
     * @param boolean $ForceHTTPSRedirect <p>是否开启了HTTPS强制跳转</p>
     * @param string $ForceHTTPSRedirectTaskStatus <p>HTTPS强制跳转任务的状态</p><p>枚举值：</p><ul><li>Finished： 任务完成</li><li>Updating： 任务更新中</li><li>Failed： 任务失败</li></ul>
     * @param boolean $ForceHTTPSRedirectConfigurable <p>能否配置HTTPS强制跳转</p>
     * @param string $CloudFirewallEndPointId <p>云防火墙终端节点 ID，空表示未绑定。只在公网 IPv4 上回显 ACL，不查询 CLB。</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $CloudFirewallEndPointServiceId <p>云防火墙终端节点服务 ID，空表示未绑定。只在公网 IPv4 上回显 ACL，不查询 CLB。</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $LoadBalancerType <p>内网 CLB 类型：L4 / L7（ResolveAclLoadBalancerType 权威口径）</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param boolean $LoadBalancerTypeEditable <p>是否可切换类型（云梯=false、状态非 Open=false）</p>
注意：此字段可能返回 null，表示取不到有效值。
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
        if (array_key_exists("ConsoleType",$param) and $param["ConsoleType"] !== null) {
            $this->ConsoleType = $param["ConsoleType"];
        }

        if (array_key_exists("HttpUrl",$param) and $param["HttpUrl"] !== null) {
            $this->HttpUrl = $param["HttpUrl"];
        }

        if (array_key_exists("HttpsUrl",$param) and $param["HttpsUrl"] !== null) {
            $this->HttpsUrl = $param["HttpsUrl"];
        }

        if (array_key_exists("NetType",$param) and $param["NetType"] !== null) {
            $this->NetType = $param["NetType"];
        }

        if (array_key_exists("AdminUser",$param) and $param["AdminUser"] !== null) {
            $this->AdminUser = $param["AdminUser"];
        }

        if (array_key_exists("AdminPassword",$param) and $param["AdminPassword"] !== null) {
            $this->AdminPassword = $param["AdminPassword"];
        }

        if (array_key_exists("Status",$param) and $param["Status"] !== null) {
            $this->Status = $param["Status"];
        }

        if (array_key_exists("AccessControl",$param) and $param["AccessControl"] !== null) {
            $this->AccessControl = new NetworkAccessControl();
            $this->AccessControl->deserialize($param["AccessControl"]);
        }

        if (array_key_exists("SubnetId",$param) and $param["SubnetId"] !== null) {
            $this->SubnetId = $param["SubnetId"];
        }

        if (array_key_exists("VpcId",$param) and $param["VpcId"] !== null) {
            $this->VpcId = $param["VpcId"];
        }

        if (array_key_exists("Description",$param) and $param["Description"] !== null) {
            $this->Description = $param["Description"];
        }

        if (array_key_exists("SlaType",$param) and $param["SlaType"] !== null) {
            $this->SlaType = $param["SlaType"];
        }

        if (array_key_exists("SlaName",$param) and $param["SlaName"] !== null) {
            $this->SlaName = $param["SlaName"];
        }

        if (array_key_exists("Vip",$param) and $param["Vip"] !== null) {
            $this->Vip = $param["Vip"];
        }

        if (array_key_exists("InternetMaxBandwidthOut",$param) and $param["InternetMaxBandwidthOut"] !== null) {
            $this->InternetMaxBandwidthOut = $param["InternetMaxBandwidthOut"];
        }

        if (array_key_exists("MultiZoneFlag",$param) and $param["MultiZoneFlag"] !== null) {
            $this->MultiZoneFlag = $param["MultiZoneFlag"];
        }

        if (array_key_exists("MasterZoneId",$param) and $param["MasterZoneId"] !== null) {
            $this->MasterZoneId = $param["MasterZoneId"];
        }

        if (array_key_exists("SlaveZoneId",$param) and $param["SlaveZoneId"] !== null) {
            $this->SlaveZoneId = $param["SlaveZoneId"];
        }

        if (array_key_exists("MasterZoneName",$param) and $param["MasterZoneName"] !== null) {
            $this->MasterZoneName = $param["MasterZoneName"];
        }

        if (array_key_exists("SlaveZoneName",$param) and $param["SlaveZoneName"] !== null) {
            $this->SlaveZoneName = $param["SlaveZoneName"];
        }

        if (array_key_exists("NetworkId",$param) and $param["NetworkId"] !== null) {
            $this->NetworkId = $param["NetworkId"];
        }

        if (array_key_exists("IPV6FullChain",$param) and $param["IPV6FullChain"] !== null) {
            $this->IPV6FullChain = $param["IPV6FullChain"];
        }

        if (array_key_exists("CustomizedConfigContent",$param) and $param["CustomizedConfigContent"] !== null) {
            $this->CustomizedConfigContent = $param["CustomizedConfigContent"];
        }

        if (array_key_exists("ForceHTTPSRedirect",$param) and $param["ForceHTTPSRedirect"] !== null) {
            $this->ForceHTTPSRedirect = $param["ForceHTTPSRedirect"];
        }

        if (array_key_exists("ForceHTTPSRedirectTaskStatus",$param) and $param["ForceHTTPSRedirectTaskStatus"] !== null) {
            $this->ForceHTTPSRedirectTaskStatus = $param["ForceHTTPSRedirectTaskStatus"];
        }

        if (array_key_exists("ForceHTTPSRedirectConfigurable",$param) and $param["ForceHTTPSRedirectConfigurable"] !== null) {
            $this->ForceHTTPSRedirectConfigurable = $param["ForceHTTPSRedirectConfigurable"];
        }

        if (array_key_exists("CloudFirewallEndPointId",$param) and $param["CloudFirewallEndPointId"] !== null) {
            $this->CloudFirewallEndPointId = $param["CloudFirewallEndPointId"];
        }

        if (array_key_exists("CloudFirewallEndPointServiceId",$param) and $param["CloudFirewallEndPointServiceId"] !== null) {
            $this->CloudFirewallEndPointServiceId = $param["CloudFirewallEndPointServiceId"];
        }

        if (array_key_exists("LoadBalancerType",$param) and $param["LoadBalancerType"] !== null) {
            $this->LoadBalancerType = $param["LoadBalancerType"];
        }

        if (array_key_exists("LoadBalancerTypeEditable",$param) and $param["LoadBalancerTypeEditable"] !== null) {
            $this->LoadBalancerTypeEditable = $param["LoadBalancerTypeEditable"];
        }
    }
}
