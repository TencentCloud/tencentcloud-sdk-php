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
namespace TencentCloud\Tem\V20210701\Models;
use TencentCloud\Common\AbstractModel;

/**
 * eks service info
 *
 * @method string getName() 获取服务名称
 * @method void setName(string $Name) 设置服务名称
 * @method array getPorts() 获取可用端口
 * @method void setPorts(array $Ports) 设置可用端口
 * @method string getYaml() 获取yaml 内容
 * @method void setYaml(string $Yaml) 设置yaml 内容
 * @method string getApplicationName() 获取服务名
 * @method void setApplicationName(string $ApplicationName) 设置服务名
 * @method string getVersionName() 获取版本名
 * @method void setVersionName(string $VersionName) 设置版本名
 * @method array getClusterIp() 获取内网ip
 * @method void setClusterIp(array $ClusterIp) 设置内网ip
 * @method string getExternalIp() 获取外网ip
 * @method void setExternalIp(string $ExternalIp) 设置外网ip
 * @method string getType() 获取访问类型，可选值：
- EXTERNAL（公网访问）
- VPC（vpc内访问）
- CLUSTER（集群内访问）
 * @method void setType(string $Type) 设置访问类型，可选值：
- EXTERNAL（公网访问）
- VPC（vpc内访问）
- CLUSTER（集群内访问）
 * @method string getSubnetId() 获取子网 ID，只在类型为 vpc 访问时才有值，可在私有网络控制台子网页查看，或通过查询子网列表接口获取
 * @method void setSubnetId(string $SubnetId) 设置子网 ID，只在类型为 vpc 访问时才有值，可在私有网络控制台子网页查看，或通过查询子网列表接口获取
 * @method string getLoadBalanceId() 获取负载均衡实例 ID，只在外网访问和 vpc 内访问时才有值（默认自动创建），可在负载均衡 CLB 控制台实例页面查看，或通过查询负载均衡实例列表接口获取
 * @method void setLoadBalanceId(string $LoadBalanceId) 设置负载均衡实例 ID，只在外网访问和 vpc 内访问时才有值（默认自动创建），可在负载均衡 CLB 控制台实例页面查看，或通过查询负载均衡实例列表接口获取
 * @method array getPortMappings() 获取端口映射
 * @method void setPortMappings(array $PortMappings) 设置端口映射
 * @method array getServicePortMappingList() 获取每种类型访问配置详情
 * @method void setServicePortMappingList(array $ServicePortMappingList) 设置每种类型访问配置详情
 * @method boolean getFlushAll() 获取刷新复写所有类型
 * @method void setFlushAll(boolean $FlushAll) 设置刷新复写所有类型
 * @method integer getEnableRegistryNextDeploy() 获取1: 下次部署自动注入注册中心信息；0：不注入
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setEnableRegistryNextDeploy(integer $EnableRegistryNextDeploy) 设置1: 下次部署自动注入注册中心信息；0：不注入
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getApplicationId() 获取返回应用id
 * @method void setApplicationId(string $ApplicationId) 设置返回应用id
 * @method boolean getAllIpDone() 获取所有服务IP是否已经ready
 * @method void setAllIpDone(boolean $AllIpDone) 设置所有服务IP是否已经ready
 * @method string getExternalDomain() 获取clb 域名
 * @method void setExternalDomain(string $ExternalDomain) 设置clb 域名
 */
class EksService extends AbstractModel
{
    /**
     * @var string 服务名称
     */
    public $Name;

    /**
     * @var array 可用端口
     */
    public $Ports;

    /**
     * @var string yaml 内容
     */
    public $Yaml;

    /**
     * @var string 服务名
     */
    public $ApplicationName;

    /**
     * @var string 版本名
     */
    public $VersionName;

    /**
     * @var array 内网ip
     */
    public $ClusterIp;

    /**
     * @var string 外网ip
     */
    public $ExternalIp;

    /**
     * @var string 访问类型，可选值：
- EXTERNAL（公网访问）
- VPC（vpc内访问）
- CLUSTER（集群内访问）
     */
    public $Type;

    /**
     * @var string 子网 ID，只在类型为 vpc 访问时才有值，可在私有网络控制台子网页查看，或通过查询子网列表接口获取
     */
    public $SubnetId;

    /**
     * @var string 负载均衡实例 ID，只在外网访问和 vpc 内访问时才有值（默认自动创建），可在负载均衡 CLB 控制台实例页面查看，或通过查询负载均衡实例列表接口获取
     */
    public $LoadBalanceId;

    /**
     * @var array 端口映射
     */
    public $PortMappings;

    /**
     * @var array 每种类型访问配置详情
     */
    public $ServicePortMappingList;

    /**
     * @var boolean 刷新复写所有类型
     */
    public $FlushAll;

    /**
     * @var integer 1: 下次部署自动注入注册中心信息；0：不注入
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $EnableRegistryNextDeploy;

    /**
     * @var string 返回应用id
     */
    public $ApplicationId;

    /**
     * @var boolean 所有服务IP是否已经ready
     */
    public $AllIpDone;

    /**
     * @var string clb 域名
     */
    public $ExternalDomain;

    /**
     * @param string $Name 服务名称
     * @param array $Ports 可用端口
     * @param string $Yaml yaml 内容
     * @param string $ApplicationName 服务名
     * @param string $VersionName 版本名
     * @param array $ClusterIp 内网ip
     * @param string $ExternalIp 外网ip
     * @param string $Type 访问类型，可选值：
- EXTERNAL（公网访问）
- VPC（vpc内访问）
- CLUSTER（集群内访问）
     * @param string $SubnetId 子网 ID，只在类型为 vpc 访问时才有值，可在私有网络控制台子网页查看，或通过查询子网列表接口获取
     * @param string $LoadBalanceId 负载均衡实例 ID，只在外网访问和 vpc 内访问时才有值（默认自动创建），可在负载均衡 CLB 控制台实例页面查看，或通过查询负载均衡实例列表接口获取
     * @param array $PortMappings 端口映射
     * @param array $ServicePortMappingList 每种类型访问配置详情
     * @param boolean $FlushAll 刷新复写所有类型
     * @param integer $EnableRegistryNextDeploy 1: 下次部署自动注入注册中心信息；0：不注入
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $ApplicationId 返回应用id
     * @param boolean $AllIpDone 所有服务IP是否已经ready
     * @param string $ExternalDomain clb 域名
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

        if (array_key_exists("Ports",$param) and $param["Ports"] !== null) {
            $this->Ports = $param["Ports"];
        }

        if (array_key_exists("Yaml",$param) and $param["Yaml"] !== null) {
            $this->Yaml = $param["Yaml"];
        }

        if (array_key_exists("ApplicationName",$param) and $param["ApplicationName"] !== null) {
            $this->ApplicationName = $param["ApplicationName"];
        }

        if (array_key_exists("VersionName",$param) and $param["VersionName"] !== null) {
            $this->VersionName = $param["VersionName"];
        }

        if (array_key_exists("ClusterIp",$param) and $param["ClusterIp"] !== null) {
            $this->ClusterIp = $param["ClusterIp"];
        }

        if (array_key_exists("ExternalIp",$param) and $param["ExternalIp"] !== null) {
            $this->ExternalIp = $param["ExternalIp"];
        }

        if (array_key_exists("Type",$param) and $param["Type"] !== null) {
            $this->Type = $param["Type"];
        }

        if (array_key_exists("SubnetId",$param) and $param["SubnetId"] !== null) {
            $this->SubnetId = $param["SubnetId"];
        }

        if (array_key_exists("LoadBalanceId",$param) and $param["LoadBalanceId"] !== null) {
            $this->LoadBalanceId = $param["LoadBalanceId"];
        }

        if (array_key_exists("PortMappings",$param) and $param["PortMappings"] !== null) {
            $this->PortMappings = [];
            foreach ($param["PortMappings"] as $key => $value){
                $obj = new PortMapping();
                $obj->deserialize($value);
                array_push($this->PortMappings, $obj);
            }
        }

        if (array_key_exists("ServicePortMappingList",$param) and $param["ServicePortMappingList"] !== null) {
            $this->ServicePortMappingList = [];
            foreach ($param["ServicePortMappingList"] as $key => $value){
                $obj = new ServicePortMapping();
                $obj->deserialize($value);
                array_push($this->ServicePortMappingList, $obj);
            }
        }

        if (array_key_exists("FlushAll",$param) and $param["FlushAll"] !== null) {
            $this->FlushAll = $param["FlushAll"];
        }

        if (array_key_exists("EnableRegistryNextDeploy",$param) and $param["EnableRegistryNextDeploy"] !== null) {
            $this->EnableRegistryNextDeploy = $param["EnableRegistryNextDeploy"];
        }

        if (array_key_exists("ApplicationId",$param) and $param["ApplicationId"] !== null) {
            $this->ApplicationId = $param["ApplicationId"];
        }

        if (array_key_exists("AllIpDone",$param) and $param["AllIpDone"] !== null) {
            $this->AllIpDone = $param["AllIpDone"];
        }

        if (array_key_exists("ExternalDomain",$param) and $param["ExternalDomain"] !== null) {
            $this->ExternalDomain = $param["ExternalDomain"];
        }
    }
}
