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
namespace TencentCloud\Cdwch\V20200915\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 实例节点描述信息
 *
 * @method string getIp() 获取<p>IP地址</p>
 * @method void setIp(string $Ip) 设置<p>IP地址</p>
 * @method string getSpec() 获取<p>机型，如 S1</p>
 * @method void setSpec(string $Spec) 设置<p>机型，如 S1</p>
 * @method integer getCore() 获取<p>cpu核数</p>
 * @method void setCore(integer $Core) 设置<p>cpu核数</p>
 * @method integer getMemory() 获取<p>内存大小</p>
 * @method void setMemory(integer $Memory) 设置<p>内存大小</p>
 * @method string getDiskType() 获取<p>磁盘类型</p>
 * @method void setDiskType(string $DiskType) 设置<p>磁盘类型</p>
 * @method integer getDiskSize() 获取<p>磁盘大小</p>
 * @method void setDiskSize(integer $DiskSize) 设置<p>磁盘大小</p>
 * @method string getCluster() 获取<p>所属clickhouse cluster名称</p>
 * @method void setCluster(string $Cluster) 设置<p>所属clickhouse cluster名称</p>
 * @method array getNodeGroups() 获取<p>节点所属的分组信息</p>
 * @method void setNodeGroups(array $NodeGroups) 设置<p>节点所属的分组信息</p>
 * @method string getRip() 获取<p>VPC IP</p>
 * @method void setRip(string $Rip) 设置<p>VPC IP</p>
 * @method boolean getIsCHProxy() 获取<p>ture的时候表示该节点上部署了chPROXY进程</p>
 * @method void setIsCHProxy(boolean $IsCHProxy) 设置<p>ture的时候表示该节点上部署了chPROXY进程</p>
 * @method string getStatus() 获取<p>节点状态</p>
 * @method void setStatus(string $Status) 设置<p>节点状态</p>
 * @method string getUUID() 获取<p>节点uuid</p>
 * @method void setUUID(string $UUID) 设置<p>节点uuid</p>
 * @method string getZone() 获取<p>区</p>
 * @method void setZone(string $Zone) 设置<p>区</p>
 * @method string getZoneDesc() 获取<p>去描述</p>
 * @method void setZoneDesc(string $ZoneDesc) 设置<p>去描述</p>
 * @method string getRealResourceId() 获取<p>真实资源id</p>
 * @method void setRealResourceId(string $RealResourceId) 设置<p>真实资源id</p>
 * @method string getSubnetId() 获取<p>子网信息</p>
 * @method void setSubnetId(string $SubnetId) 设置<p>子网信息</p>
 * @method string getDirectIP() 获取<p>私有链接的直连ip</p>
 * @method void setDirectIP(string $DirectIP) 设置<p>私有链接的直连ip</p>
 */
class InstanceNode extends AbstractModel
{
    /**
     * @var string <p>IP地址</p>
     */
    public $Ip;

    /**
     * @var string <p>机型，如 S1</p>
     */
    public $Spec;

    /**
     * @var integer <p>cpu核数</p>
     */
    public $Core;

    /**
     * @var integer <p>内存大小</p>
     */
    public $Memory;

    /**
     * @var string <p>磁盘类型</p>
     */
    public $DiskType;

    /**
     * @var integer <p>磁盘大小</p>
     */
    public $DiskSize;

    /**
     * @var string <p>所属clickhouse cluster名称</p>
     */
    public $Cluster;

    /**
     * @var array <p>节点所属的分组信息</p>
     */
    public $NodeGroups;

    /**
     * @var string <p>VPC IP</p>
     */
    public $Rip;

    /**
     * @var boolean <p>ture的时候表示该节点上部署了chPROXY进程</p>
     */
    public $IsCHProxy;

    /**
     * @var string <p>节点状态</p>
     */
    public $Status;

    /**
     * @var string <p>节点uuid</p>
     */
    public $UUID;

    /**
     * @var string <p>区</p>
     */
    public $Zone;

    /**
     * @var string <p>去描述</p>
     */
    public $ZoneDesc;

    /**
     * @var string <p>真实资源id</p>
     */
    public $RealResourceId;

    /**
     * @var string <p>子网信息</p>
     */
    public $SubnetId;

    /**
     * @var string <p>私有链接的直连ip</p>
     */
    public $DirectIP;

    /**
     * @param string $Ip <p>IP地址</p>
     * @param string $Spec <p>机型，如 S1</p>
     * @param integer $Core <p>cpu核数</p>
     * @param integer $Memory <p>内存大小</p>
     * @param string $DiskType <p>磁盘类型</p>
     * @param integer $DiskSize <p>磁盘大小</p>
     * @param string $Cluster <p>所属clickhouse cluster名称</p>
     * @param array $NodeGroups <p>节点所属的分组信息</p>
     * @param string $Rip <p>VPC IP</p>
     * @param boolean $IsCHProxy <p>ture的时候表示该节点上部署了chPROXY进程</p>
     * @param string $Status <p>节点状态</p>
     * @param string $UUID <p>节点uuid</p>
     * @param string $Zone <p>区</p>
     * @param string $ZoneDesc <p>去描述</p>
     * @param string $RealResourceId <p>真实资源id</p>
     * @param string $SubnetId <p>子网信息</p>
     * @param string $DirectIP <p>私有链接的直连ip</p>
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
        if (array_key_exists("Ip",$param) and $param["Ip"] !== null) {
            $this->Ip = $param["Ip"];
        }

        if (array_key_exists("Spec",$param) and $param["Spec"] !== null) {
            $this->Spec = $param["Spec"];
        }

        if (array_key_exists("Core",$param) and $param["Core"] !== null) {
            $this->Core = $param["Core"];
        }

        if (array_key_exists("Memory",$param) and $param["Memory"] !== null) {
            $this->Memory = $param["Memory"];
        }

        if (array_key_exists("DiskType",$param) and $param["DiskType"] !== null) {
            $this->DiskType = $param["DiskType"];
        }

        if (array_key_exists("DiskSize",$param) and $param["DiskSize"] !== null) {
            $this->DiskSize = $param["DiskSize"];
        }

        if (array_key_exists("Cluster",$param) and $param["Cluster"] !== null) {
            $this->Cluster = $param["Cluster"];
        }

        if (array_key_exists("NodeGroups",$param) and $param["NodeGroups"] !== null) {
            $this->NodeGroups = [];
            foreach ($param["NodeGroups"] as $key => $value){
                $obj = new GroupInfo();
                $obj->deserialize($value);
                array_push($this->NodeGroups, $obj);
            }
        }

        if (array_key_exists("Rip",$param) and $param["Rip"] !== null) {
            $this->Rip = $param["Rip"];
        }

        if (array_key_exists("IsCHProxy",$param) and $param["IsCHProxy"] !== null) {
            $this->IsCHProxy = $param["IsCHProxy"];
        }

        if (array_key_exists("Status",$param) and $param["Status"] !== null) {
            $this->Status = $param["Status"];
        }

        if (array_key_exists("UUID",$param) and $param["UUID"] !== null) {
            $this->UUID = $param["UUID"];
        }

        if (array_key_exists("Zone",$param) and $param["Zone"] !== null) {
            $this->Zone = $param["Zone"];
        }

        if (array_key_exists("ZoneDesc",$param) and $param["ZoneDesc"] !== null) {
            $this->ZoneDesc = $param["ZoneDesc"];
        }

        if (array_key_exists("RealResourceId",$param) and $param["RealResourceId"] !== null) {
            $this->RealResourceId = $param["RealResourceId"];
        }

        if (array_key_exists("SubnetId",$param) and $param["SubnetId"] !== null) {
            $this->SubnetId = $param["SubnetId"];
        }

        if (array_key_exists("DirectIP",$param) and $param["DirectIP"] !== null) {
            $this->DirectIP = $param["DirectIP"];
        }
    }
}
