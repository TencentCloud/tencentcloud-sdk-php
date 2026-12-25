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
namespace TencentCloud\Cdb\V20170320\Models;
use TencentCloud\Common\AbstractModel;

/**
 * RO实例的详细信息
 *
 * @method string getMasterInstanceId() 获取<p>RO组对应的主实例的ID</p>
 * @method void setMasterInstanceId(string $MasterInstanceId) 设置<p>RO组对应的主实例的ID</p>
 * @method string getRoStatus() 获取<p>RO实例在RO组内的状态，可能的值：online-在线，offline-下线</p>
 * @method void setRoStatus(string $RoStatus) 设置<p>RO实例在RO组内的状态，可能的值：online-在线，offline-下线</p>
 * @method string getOfflineTime() 获取<p>RO实例在RO组内上一次下线的时间</p>
 * @method void setOfflineTime(string $OfflineTime) 设置<p>RO实例在RO组内上一次下线的时间</p>
 * @method integer getWeight() 获取<p>RO实例在RO组内的权重</p>
 * @method void setWeight(integer $Weight) 设置<p>RO实例在RO组内的权重</p>
 * @method string getRegion() 获取<p>RO实例所在区域名称，如ap-shanghai</p>
 * @method void setRegion(string $Region) 设置<p>RO实例所在区域名称，如ap-shanghai</p>
 * @method string getZone() 获取<p>RO可用区的正式名称，如 ap-shanghai-2</p>
 * @method void setZone(string $Zone) 设置<p>RO可用区的正式名称，如 ap-shanghai-2</p>
 * @method string getInstanceId() 获取<p>RO实例ID，格式如：cdbro-c1nl9rpv</p>
 * @method void setInstanceId(string $InstanceId) 设置<p>RO实例ID，格式如：cdbro-c1nl9rpv</p>
 * @method integer getStatus() 获取<p>RO实例状态，可能返回值：0-创建中，1-运行中，3-异地RO（仅在使用DescribeDBInstances查询主实例信息时，返回值中异地RO的状态恒等于3，其他场景下无此值），4-删除中</p>
 * @method void setStatus(integer $Status) 设置<p>RO实例状态，可能返回值：0-创建中，1-运行中，3-异地RO（仅在使用DescribeDBInstances查询主实例信息时，返回值中异地RO的状态恒等于3，其他场景下无此值），4-删除中</p>
 * @method integer getInstanceType() 获取<p>实例类型，可能返回值：1-主实例，2-灾备实例，3-只读实例</p>
 * @method void setInstanceType(integer $InstanceType) 设置<p>实例类型，可能返回值：1-主实例，2-灾备实例，3-只读实例</p>
 * @method string getInstanceName() 获取<p>RO实例名称</p>
 * @method void setInstanceName(string $InstanceName) 设置<p>RO实例名称</p>
 * @method integer getHourFeeStatus() 获取<p>按量计费状态，可能的取值：1-正常，2-欠费</p>
 * @method void setHourFeeStatus(integer $HourFeeStatus) 设置<p>按量计费状态，可能的取值：1-正常，2-欠费</p>
 * @method integer getTaskStatus() 获取<p>RO实例任务状态，可能返回值：<br>0-没有任务<br>1-升级中<br>2-数据导入中<br>3-开放Slave中<br>4-外网访问开通中<br>5-批量操作执行中<br>6-回档中<br>7-外网访问关闭中<br>8-密码修改中<br>9-实例名修改中<br>10-重启中<br>12-自建迁移中<br>13-删除库表中<br>14-灾备实例创建同步中</p>
 * @method void setTaskStatus(integer $TaskStatus) 设置<p>RO实例任务状态，可能返回值：<br>0-没有任务<br>1-升级中<br>2-数据导入中<br>3-开放Slave中<br>4-外网访问开通中<br>5-批量操作执行中<br>6-回档中<br>7-外网访问关闭中<br>8-密码修改中<br>9-实例名修改中<br>10-重启中<br>12-自建迁移中<br>13-删除库表中<br>14-灾备实例创建同步中</p>
 * @method integer getMemory() 获取<p>RO实例内存大小，单位：MB</p>
 * @method void setMemory(integer $Memory) 设置<p>RO实例内存大小，单位：MB</p>
 * @method integer getVolume() 获取<p>RO实例硬盘大小，单位：GB</p>
 * @method void setVolume(integer $Volume) 设置<p>RO实例硬盘大小，单位：GB</p>
 * @method integer getQps() 获取<p>每次查询数量</p>
 * @method void setQps(integer $Qps) 设置<p>每次查询数量</p>
 * @method string getVip() 获取<p>RO实例的内网IP地址</p>
 * @method void setVip(string $Vip) 设置<p>RO实例的内网IP地址</p>
 * @method integer getVport() 获取<p>RO实例访问端口</p>
 * @method void setVport(integer $Vport) 设置<p>RO实例访问端口</p>
 * @method integer getVpcId() 获取<p>RO实例所在私有网络ID</p>
 * @method void setVpcId(integer $VpcId) 设置<p>RO实例所在私有网络ID</p>
 * @method integer getSubnetId() 获取<p>RO实例所在私有网络子网ID</p>
 * @method void setSubnetId(integer $SubnetId) 设置<p>RO实例所在私有网络子网ID</p>
 * @method string getDeviceType() 获取<p>RO实例规格描述，目前可取值 CUSTOM</p>
 * @method void setDeviceType(string $DeviceType) 设置<p>RO实例规格描述，目前可取值 CUSTOM</p>
 * @method string getEngineVersion() 获取<p>RO实例数据库引擎版本，可能返回值：5.1、5.5、5.6、5.7、8.0</p>
 * @method void setEngineVersion(string $EngineVersion) 设置<p>RO实例数据库引擎版本，可能返回值：5.1、5.5、5.6、5.7、8.0</p>
 * @method string getDeadlineTime() 获取<p>RO实例到期时间，时间格式：yyyy-mm-dd hh:mm:ss，如实例为按量计费模式，则此字段值为0000-00-00 00:00:00</p>
 * @method void setDeadlineTime(string $DeadlineTime) 设置<p>RO实例到期时间，时间格式：yyyy-mm-dd hh:mm:ss，如实例为按量计费模式，则此字段值为0000-00-00 00:00:00</p>
 * @method integer getPayType() 获取<p>RO实例计费类型，可能返回值：0-包年包月，1-按量计费，2-后付费月结</p>
 * @method void setPayType(integer $PayType) 设置<p>RO实例计费类型，可能返回值：0-包年包月，1-按量计费，2-后付费月结</p>
 * @method string getReplicationStatus() 获取<p>RO延迟复制状态。</p>
 * @method void setReplicationStatus(string $ReplicationStatus) 设置<p>RO延迟复制状态。</p>
 */
class RoInstanceInfo extends AbstractModel
{
    /**
     * @var string <p>RO组对应的主实例的ID</p>
     */
    public $MasterInstanceId;

    /**
     * @var string <p>RO实例在RO组内的状态，可能的值：online-在线，offline-下线</p>
     */
    public $RoStatus;

    /**
     * @var string <p>RO实例在RO组内上一次下线的时间</p>
     */
    public $OfflineTime;

    /**
     * @var integer <p>RO实例在RO组内的权重</p>
     */
    public $Weight;

    /**
     * @var string <p>RO实例所在区域名称，如ap-shanghai</p>
     */
    public $Region;

    /**
     * @var string <p>RO可用区的正式名称，如 ap-shanghai-2</p>
     */
    public $Zone;

    /**
     * @var string <p>RO实例ID，格式如：cdbro-c1nl9rpv</p>
     */
    public $InstanceId;

    /**
     * @var integer <p>RO实例状态，可能返回值：0-创建中，1-运行中，3-异地RO（仅在使用DescribeDBInstances查询主实例信息时，返回值中异地RO的状态恒等于3，其他场景下无此值），4-删除中</p>
     */
    public $Status;

    /**
     * @var integer <p>实例类型，可能返回值：1-主实例，2-灾备实例，3-只读实例</p>
     */
    public $InstanceType;

    /**
     * @var string <p>RO实例名称</p>
     */
    public $InstanceName;

    /**
     * @var integer <p>按量计费状态，可能的取值：1-正常，2-欠费</p>
     */
    public $HourFeeStatus;

    /**
     * @var integer <p>RO实例任务状态，可能返回值：<br>0-没有任务<br>1-升级中<br>2-数据导入中<br>3-开放Slave中<br>4-外网访问开通中<br>5-批量操作执行中<br>6-回档中<br>7-外网访问关闭中<br>8-密码修改中<br>9-实例名修改中<br>10-重启中<br>12-自建迁移中<br>13-删除库表中<br>14-灾备实例创建同步中</p>
     */
    public $TaskStatus;

    /**
     * @var integer <p>RO实例内存大小，单位：MB</p>
     */
    public $Memory;

    /**
     * @var integer <p>RO实例硬盘大小，单位：GB</p>
     */
    public $Volume;

    /**
     * @var integer <p>每次查询数量</p>
     */
    public $Qps;

    /**
     * @var string <p>RO实例的内网IP地址</p>
     */
    public $Vip;

    /**
     * @var integer <p>RO实例访问端口</p>
     */
    public $Vport;

    /**
     * @var integer <p>RO实例所在私有网络ID</p>
     */
    public $VpcId;

    /**
     * @var integer <p>RO实例所在私有网络子网ID</p>
     */
    public $SubnetId;

    /**
     * @var string <p>RO实例规格描述，目前可取值 CUSTOM</p>
     */
    public $DeviceType;

    /**
     * @var string <p>RO实例数据库引擎版本，可能返回值：5.1、5.5、5.6、5.7、8.0</p>
     */
    public $EngineVersion;

    /**
     * @var string <p>RO实例到期时间，时间格式：yyyy-mm-dd hh:mm:ss，如实例为按量计费模式，则此字段值为0000-00-00 00:00:00</p>
     */
    public $DeadlineTime;

    /**
     * @var integer <p>RO实例计费类型，可能返回值：0-包年包月，1-按量计费，2-后付费月结</p>
     */
    public $PayType;

    /**
     * @var string <p>RO延迟复制状态。</p>
     */
    public $ReplicationStatus;

    /**
     * @param string $MasterInstanceId <p>RO组对应的主实例的ID</p>
     * @param string $RoStatus <p>RO实例在RO组内的状态，可能的值：online-在线，offline-下线</p>
     * @param string $OfflineTime <p>RO实例在RO组内上一次下线的时间</p>
     * @param integer $Weight <p>RO实例在RO组内的权重</p>
     * @param string $Region <p>RO实例所在区域名称，如ap-shanghai</p>
     * @param string $Zone <p>RO可用区的正式名称，如 ap-shanghai-2</p>
     * @param string $InstanceId <p>RO实例ID，格式如：cdbro-c1nl9rpv</p>
     * @param integer $Status <p>RO实例状态，可能返回值：0-创建中，1-运行中，3-异地RO（仅在使用DescribeDBInstances查询主实例信息时，返回值中异地RO的状态恒等于3，其他场景下无此值），4-删除中</p>
     * @param integer $InstanceType <p>实例类型，可能返回值：1-主实例，2-灾备实例，3-只读实例</p>
     * @param string $InstanceName <p>RO实例名称</p>
     * @param integer $HourFeeStatus <p>按量计费状态，可能的取值：1-正常，2-欠费</p>
     * @param integer $TaskStatus <p>RO实例任务状态，可能返回值：<br>0-没有任务<br>1-升级中<br>2-数据导入中<br>3-开放Slave中<br>4-外网访问开通中<br>5-批量操作执行中<br>6-回档中<br>7-外网访问关闭中<br>8-密码修改中<br>9-实例名修改中<br>10-重启中<br>12-自建迁移中<br>13-删除库表中<br>14-灾备实例创建同步中</p>
     * @param integer $Memory <p>RO实例内存大小，单位：MB</p>
     * @param integer $Volume <p>RO实例硬盘大小，单位：GB</p>
     * @param integer $Qps <p>每次查询数量</p>
     * @param string $Vip <p>RO实例的内网IP地址</p>
     * @param integer $Vport <p>RO实例访问端口</p>
     * @param integer $VpcId <p>RO实例所在私有网络ID</p>
     * @param integer $SubnetId <p>RO实例所在私有网络子网ID</p>
     * @param string $DeviceType <p>RO实例规格描述，目前可取值 CUSTOM</p>
     * @param string $EngineVersion <p>RO实例数据库引擎版本，可能返回值：5.1、5.5、5.6、5.7、8.0</p>
     * @param string $DeadlineTime <p>RO实例到期时间，时间格式：yyyy-mm-dd hh:mm:ss，如实例为按量计费模式，则此字段值为0000-00-00 00:00:00</p>
     * @param integer $PayType <p>RO实例计费类型，可能返回值：0-包年包月，1-按量计费，2-后付费月结</p>
     * @param string $ReplicationStatus <p>RO延迟复制状态。</p>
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
        if (array_key_exists("MasterInstanceId",$param) and $param["MasterInstanceId"] !== null) {
            $this->MasterInstanceId = $param["MasterInstanceId"];
        }

        if (array_key_exists("RoStatus",$param) and $param["RoStatus"] !== null) {
            $this->RoStatus = $param["RoStatus"];
        }

        if (array_key_exists("OfflineTime",$param) and $param["OfflineTime"] !== null) {
            $this->OfflineTime = $param["OfflineTime"];
        }

        if (array_key_exists("Weight",$param) and $param["Weight"] !== null) {
            $this->Weight = $param["Weight"];
        }

        if (array_key_exists("Region",$param) and $param["Region"] !== null) {
            $this->Region = $param["Region"];
        }

        if (array_key_exists("Zone",$param) and $param["Zone"] !== null) {
            $this->Zone = $param["Zone"];
        }

        if (array_key_exists("InstanceId",$param) and $param["InstanceId"] !== null) {
            $this->InstanceId = $param["InstanceId"];
        }

        if (array_key_exists("Status",$param) and $param["Status"] !== null) {
            $this->Status = $param["Status"];
        }

        if (array_key_exists("InstanceType",$param) and $param["InstanceType"] !== null) {
            $this->InstanceType = $param["InstanceType"];
        }

        if (array_key_exists("InstanceName",$param) and $param["InstanceName"] !== null) {
            $this->InstanceName = $param["InstanceName"];
        }

        if (array_key_exists("HourFeeStatus",$param) and $param["HourFeeStatus"] !== null) {
            $this->HourFeeStatus = $param["HourFeeStatus"];
        }

        if (array_key_exists("TaskStatus",$param) and $param["TaskStatus"] !== null) {
            $this->TaskStatus = $param["TaskStatus"];
        }

        if (array_key_exists("Memory",$param) and $param["Memory"] !== null) {
            $this->Memory = $param["Memory"];
        }

        if (array_key_exists("Volume",$param) and $param["Volume"] !== null) {
            $this->Volume = $param["Volume"];
        }

        if (array_key_exists("Qps",$param) and $param["Qps"] !== null) {
            $this->Qps = $param["Qps"];
        }

        if (array_key_exists("Vip",$param) and $param["Vip"] !== null) {
            $this->Vip = $param["Vip"];
        }

        if (array_key_exists("Vport",$param) and $param["Vport"] !== null) {
            $this->Vport = $param["Vport"];
        }

        if (array_key_exists("VpcId",$param) and $param["VpcId"] !== null) {
            $this->VpcId = $param["VpcId"];
        }

        if (array_key_exists("SubnetId",$param) and $param["SubnetId"] !== null) {
            $this->SubnetId = $param["SubnetId"];
        }

        if (array_key_exists("DeviceType",$param) and $param["DeviceType"] !== null) {
            $this->DeviceType = $param["DeviceType"];
        }

        if (array_key_exists("EngineVersion",$param) and $param["EngineVersion"] !== null) {
            $this->EngineVersion = $param["EngineVersion"];
        }

        if (array_key_exists("DeadlineTime",$param) and $param["DeadlineTime"] !== null) {
            $this->DeadlineTime = $param["DeadlineTime"];
        }

        if (array_key_exists("PayType",$param) and $param["PayType"] !== null) {
            $this->PayType = $param["PayType"];
        }

        if (array_key_exists("ReplicationStatus",$param) and $param["ReplicationStatus"] !== null) {
            $this->ReplicationStatus = $param["ReplicationStatus"];
        }
    }
}
