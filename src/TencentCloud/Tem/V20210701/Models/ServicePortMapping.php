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
 * 端口映射详细信息结构体
 *
 * @method string getType() 获取服务类型：如：EXTERNAL，VPC，CLUSTER
 * @method void setType(string $Type) 设置服务类型：如：EXTERNAL，VPC，CLUSTER
 * @method string getServiceName() 获取服务名称
 * @method void setServiceName(string $ServiceName) 设置服务名称
 * @method string getClusterIp() 获取集群内访问vip
 * @method void setClusterIp(string $ClusterIp) 设置集群内访问vip
 * @method string getExternalIp() 获取集群外访问vip
 * @method void setExternalIp(string $ExternalIp) 设置集群外访问vip
 * @method string getSubnetId() 获取子网 ID，可在私有网络控制台子网页查看，或通过查询子网列表接口获取
 * @method void setSubnetId(string $SubnetId) 设置子网 ID，可在私有网络控制台子网页查看，或通过查询子网列表接口获取
 * @method string getVpcId() 获取私有网络 VPC ID，可在私有网络控制台 VPC 页面查看，或通过查询私有网络列表接口获取
 * @method void setVpcId(string $VpcId) 设置私有网络 VPC ID，可在私有网络控制台 VPC 页面查看，或通过查询私有网络列表接口获取
 * @method string getLoadBalanceId() 获取负载均衡实例 ID，可在负载均衡 CLB 控制台实例页面查看，或通过查询负载均衡实例列表接口获取
 * @method void setLoadBalanceId(string $LoadBalanceId) 设置负载均衡实例 ID，可在负载均衡 CLB 控制台实例页面查看，或通过查询负载均衡实例列表接口获取
 * @method string getYaml() 获取yaml 内容
 * @method void setYaml(string $Yaml) 设置yaml 内容
 * @method array getPorts() 获取暴露端口列表
 * @method void setPorts(array $Ports) 设置暴露端口列表
 * @method array getPortMappingItemList() 获取端口映射数组
 * @method void setPortMappingItemList(array $PortMappingItemList) 设置端口映射数组
 * @method string getExternalDomain() 获取clb domain
 * @method void setExternalDomain(string $ExternalDomain) 设置clb domain
 */
class ServicePortMapping extends AbstractModel
{
    /**
     * @var string 服务类型：如：EXTERNAL，VPC，CLUSTER
     */
    public $Type;

    /**
     * @var string 服务名称
     */
    public $ServiceName;

    /**
     * @var string 集群内访问vip
     */
    public $ClusterIp;

    /**
     * @var string 集群外访问vip
     */
    public $ExternalIp;

    /**
     * @var string 子网 ID，可在私有网络控制台子网页查看，或通过查询子网列表接口获取
     */
    public $SubnetId;

    /**
     * @var string 私有网络 VPC ID，可在私有网络控制台 VPC 页面查看，或通过查询私有网络列表接口获取
     */
    public $VpcId;

    /**
     * @var string 负载均衡实例 ID，可在负载均衡 CLB 控制台实例页面查看，或通过查询负载均衡实例列表接口获取
     */
    public $LoadBalanceId;

    /**
     * @var string yaml 内容
     */
    public $Yaml;

    /**
     * @var array 暴露端口列表
     */
    public $Ports;

    /**
     * @var array 端口映射数组
     */
    public $PortMappingItemList;

    /**
     * @var string clb domain
     */
    public $ExternalDomain;

    /**
     * @param string $Type 服务类型：如：EXTERNAL，VPC，CLUSTER
     * @param string $ServiceName 服务名称
     * @param string $ClusterIp 集群内访问vip
     * @param string $ExternalIp 集群外访问vip
     * @param string $SubnetId 子网 ID，可在私有网络控制台子网页查看，或通过查询子网列表接口获取
     * @param string $VpcId 私有网络 VPC ID，可在私有网络控制台 VPC 页面查看，或通过查询私有网络列表接口获取
     * @param string $LoadBalanceId 负载均衡实例 ID，可在负载均衡 CLB 控制台实例页面查看，或通过查询负载均衡实例列表接口获取
     * @param string $Yaml yaml 内容
     * @param array $Ports 暴露端口列表
     * @param array $PortMappingItemList 端口映射数组
     * @param string $ExternalDomain clb domain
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
        if (array_key_exists("Type",$param) and $param["Type"] !== null) {
            $this->Type = $param["Type"];
        }

        if (array_key_exists("ServiceName",$param) and $param["ServiceName"] !== null) {
            $this->ServiceName = $param["ServiceName"];
        }

        if (array_key_exists("ClusterIp",$param) and $param["ClusterIp"] !== null) {
            $this->ClusterIp = $param["ClusterIp"];
        }

        if (array_key_exists("ExternalIp",$param) and $param["ExternalIp"] !== null) {
            $this->ExternalIp = $param["ExternalIp"];
        }

        if (array_key_exists("SubnetId",$param) and $param["SubnetId"] !== null) {
            $this->SubnetId = $param["SubnetId"];
        }

        if (array_key_exists("VpcId",$param) and $param["VpcId"] !== null) {
            $this->VpcId = $param["VpcId"];
        }

        if (array_key_exists("LoadBalanceId",$param) and $param["LoadBalanceId"] !== null) {
            $this->LoadBalanceId = $param["LoadBalanceId"];
        }

        if (array_key_exists("Yaml",$param) and $param["Yaml"] !== null) {
            $this->Yaml = $param["Yaml"];
        }

        if (array_key_exists("Ports",$param) and $param["Ports"] !== null) {
            $this->Ports = $param["Ports"];
        }

        if (array_key_exists("PortMappingItemList",$param) and $param["PortMappingItemList"] !== null) {
            $this->PortMappingItemList = [];
            foreach ($param["PortMappingItemList"] as $key => $value){
                $obj = new ServicePortMappingItem();
                $obj->deserialize($value);
                array_push($this->PortMappingItemList, $obj);
            }
        }

        if (array_key_exists("ExternalDomain",$param) and $param["ExternalDomain"] !== null) {
            $this->ExternalDomain = $param["ExternalDomain"];
        }
    }
}
