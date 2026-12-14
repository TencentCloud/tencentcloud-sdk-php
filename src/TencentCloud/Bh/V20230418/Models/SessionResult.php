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
 * 搜索字符或图形会话时返回的SessionResul结构体
 *
 * @method string getUserName() 获取<p>用户名</p>
 * @method void setUserName(string $UserName) 设置<p>用户名</p>
 * @method string getRealName() 获取<p>姓名</p>
 * @method void setRealName(string $RealName) 设置<p>姓名</p>
 * @method string getAccount() 获取<p>主机账号</p>
 * @method void setAccount(string $Account) 设置<p>主机账号</p>
 * @method string getStartTime() 获取<p>开始时间</p>
 * @method void setStartTime(string $StartTime) 设置<p>开始时间</p>
 * @method string getEndTime() 获取<p>结束时间</p>
 * @method void setEndTime(string $EndTime) 设置<p>结束时间</p>
 * @method integer getSize() 获取<p>会话大小</p><p>单位：Byte</p>
 * @method void setSize(integer $Size) 设置<p>会话大小</p><p>单位：Byte</p>
 * @method string getInstanceId() 获取<p>设备ID</p>
 * @method void setInstanceId(string $InstanceId) 设置<p>设备ID</p>
 * @method string getDeviceName() 获取<p>设备名</p>
 * @method void setDeviceName(string $DeviceName) 设置<p>设备名</p>
 * @method string getPrivateIp() 获取<p>内部Ip</p>
 * @method void setPrivateIp(string $PrivateIp) 设置<p>内部Ip</p>
 * @method string getPublicIp() 获取<p>外部Ip</p>
 * @method void setPublicIp(string $PublicIp) 设置<p>外部Ip</p>
 * @method string getFromIp() 获取<p>来源Ip</p>
 * @method void setFromIp(string $FromIp) 设置<p>来源Ip</p>
 * @method float getDuration() 获取<p>会话持续时长</p><p>单位：秒</p>
 * @method void setDuration(float $Duration) 设置<p>会话持续时长</p><p>单位：秒</p>
 * @method integer getCount() 获取<p>该会话内命令数量 ，搜索图形会话时该字段无意义</p>
 * @method void setCount(integer $Count) 设置<p>该会话内命令数量 ，搜索图形会话时该字段无意义</p>
 * @method integer getDangerCount() 获取<p>该会话内高危命令数，搜索图形时该字段无意义</p>
 * @method void setDangerCount(integer $DangerCount) 设置<p>该会话内高危命令数，搜索图形时该字段无意义</p>
 * @method integer getStatus() 获取<p>会话状态，如1会话活跃  2会话结束  3强制离线  4其他错误</p>
 * @method void setStatus(integer $Status) 设置<p>会话状态，如1会话活跃  2会话结束  3强制离线  4其他错误</p>
 * @method string getId() 获取<p>会话Id</p>
 * @method void setId(string $Id) 设置<p>会话Id</p>
 * @method string getApCode() 获取<p>设备所属的地域</p>
 * @method void setApCode(string $ApCode) 设置<p>设备所属的地域</p>
 * @method string getProtocol() 获取<p>会话协议</p>
 * @method void setProtocol(string $Protocol) 设置<p>会话协议</p>
 * @method integer getAppAssetKind() 获取<p>应用资产类型：1-web</p>
 * @method void setAppAssetKind(integer $AppAssetKind) 设置<p>应用资产类型：1-web</p>
 * @method string getAppAssetUrl() 获取<p>应用资产url</p>
 * @method void setAppAssetUrl(string $AppAssetUrl) 设置<p>应用资产url</p>
 * @method integer getReplayType() 获取<p>回放类型 默认0, 1-rfb 2-mp4 3-ssh</p>
 * @method void setReplayType(integer $ReplayType) 设置<p>回放类型 默认0, 1-rfb 2-mp4 3-ssh</p>
 * @method string getDeviceKind() 获取<p>会话资产类型</p>
 * @method void setDeviceKind(string $DeviceKind) 设置<p>会话资产类型</p>
 * @method string getNamespace() 获取<p>K8S集群命名空间</p>
 * @method void setNamespace(string $Namespace) 设置<p>K8S集群命名空间</p>
 * @method string getWorkload() 获取<p>K8S集群工作负载</p>
 * @method void setWorkload(string $Workload) 设置<p>K8S集群工作负载</p>
 * @method string getPodName() 获取<p>K8S集群容器名称</p>
 * @method void setPodName(string $PodName) 设置<p>K8S集群容器名称</p>
 * @method integer getMode() 获取<p>访问方式 1-直链 2-客户端 3-web 大部分情况下是2</p>
 * @method void setMode(integer $Mode) 设置<p>访问方式 1-直链 2-客户端 3-web 大部分情况下是2</p>
 * @method integer getDisableMonitor() 获取<p>是否禁用会话监控。0-不禁用；1-禁用会话，仅展示中断；2-禁用会话，不展示中断</p>
 * @method void setDisableMonitor(integer $DisableMonitor) 设置<p>是否禁用会话监控。0-不禁用；1-禁用会话，仅展示中断；2-禁用会话，不展示中断</p>
 * @method float getRealTimeBandwidthIn() 获取<p>实时入带宽，单位Mbps</p>
 * @method void setRealTimeBandwidthIn(float $RealTimeBandwidthIn) 设置<p>实时入带宽，单位Mbps</p>
 * @method float getRealTimeBandwidthOut() 获取<p>实时出带宽，单位Mbps</p>
 * @method void setRealTimeBandwidthOut(float $RealTimeBandwidthOut) 设置<p>实时出带宽，单位Mbps</p>
 */
class SessionResult extends AbstractModel
{
    /**
     * @var string <p>用户名</p>
     */
    public $UserName;

    /**
     * @var string <p>姓名</p>
     */
    public $RealName;

    /**
     * @var string <p>主机账号</p>
     */
    public $Account;

    /**
     * @var string <p>开始时间</p>
     */
    public $StartTime;

    /**
     * @var string <p>结束时间</p>
     */
    public $EndTime;

    /**
     * @var integer <p>会话大小</p><p>单位：Byte</p>
     */
    public $Size;

    /**
     * @var string <p>设备ID</p>
     */
    public $InstanceId;

    /**
     * @var string <p>设备名</p>
     */
    public $DeviceName;

    /**
     * @var string <p>内部Ip</p>
     */
    public $PrivateIp;

    /**
     * @var string <p>外部Ip</p>
     */
    public $PublicIp;

    /**
     * @var string <p>来源Ip</p>
     */
    public $FromIp;

    /**
     * @var float <p>会话持续时长</p><p>单位：秒</p>
     */
    public $Duration;

    /**
     * @var integer <p>该会话内命令数量 ，搜索图形会话时该字段无意义</p>
     */
    public $Count;

    /**
     * @var integer <p>该会话内高危命令数，搜索图形时该字段无意义</p>
     */
    public $DangerCount;

    /**
     * @var integer <p>会话状态，如1会话活跃  2会话结束  3强制离线  4其他错误</p>
     */
    public $Status;

    /**
     * @var string <p>会话Id</p>
     */
    public $Id;

    /**
     * @var string <p>设备所属的地域</p>
     */
    public $ApCode;

    /**
     * @var string <p>会话协议</p>
     */
    public $Protocol;

    /**
     * @var integer <p>应用资产类型：1-web</p>
     */
    public $AppAssetKind;

    /**
     * @var string <p>应用资产url</p>
     */
    public $AppAssetUrl;

    /**
     * @var integer <p>回放类型 默认0, 1-rfb 2-mp4 3-ssh</p>
     */
    public $ReplayType;

    /**
     * @var string <p>会话资产类型</p>
     */
    public $DeviceKind;

    /**
     * @var string <p>K8S集群命名空间</p>
     */
    public $Namespace;

    /**
     * @var string <p>K8S集群工作负载</p>
     */
    public $Workload;

    /**
     * @var string <p>K8S集群容器名称</p>
     */
    public $PodName;

    /**
     * @var integer <p>访问方式 1-直链 2-客户端 3-web 大部分情况下是2</p>
     */
    public $Mode;

    /**
     * @var integer <p>是否禁用会话监控。0-不禁用；1-禁用会话，仅展示中断；2-禁用会话，不展示中断</p>
     */
    public $DisableMonitor;

    /**
     * @var float <p>实时入带宽，单位Mbps</p>
     */
    public $RealTimeBandwidthIn;

    /**
     * @var float <p>实时出带宽，单位Mbps</p>
     */
    public $RealTimeBandwidthOut;

    /**
     * @param string $UserName <p>用户名</p>
     * @param string $RealName <p>姓名</p>
     * @param string $Account <p>主机账号</p>
     * @param string $StartTime <p>开始时间</p>
     * @param string $EndTime <p>结束时间</p>
     * @param integer $Size <p>会话大小</p><p>单位：Byte</p>
     * @param string $InstanceId <p>设备ID</p>
     * @param string $DeviceName <p>设备名</p>
     * @param string $PrivateIp <p>内部Ip</p>
     * @param string $PublicIp <p>外部Ip</p>
     * @param string $FromIp <p>来源Ip</p>
     * @param float $Duration <p>会话持续时长</p><p>单位：秒</p>
     * @param integer $Count <p>该会话内命令数量 ，搜索图形会话时该字段无意义</p>
     * @param integer $DangerCount <p>该会话内高危命令数，搜索图形时该字段无意义</p>
     * @param integer $Status <p>会话状态，如1会话活跃  2会话结束  3强制离线  4其他错误</p>
     * @param string $Id <p>会话Id</p>
     * @param string $ApCode <p>设备所属的地域</p>
     * @param string $Protocol <p>会话协议</p>
     * @param integer $AppAssetKind <p>应用资产类型：1-web</p>
     * @param string $AppAssetUrl <p>应用资产url</p>
     * @param integer $ReplayType <p>回放类型 默认0, 1-rfb 2-mp4 3-ssh</p>
     * @param string $DeviceKind <p>会话资产类型</p>
     * @param string $Namespace <p>K8S集群命名空间</p>
     * @param string $Workload <p>K8S集群工作负载</p>
     * @param string $PodName <p>K8S集群容器名称</p>
     * @param integer $Mode <p>访问方式 1-直链 2-客户端 3-web 大部分情况下是2</p>
     * @param integer $DisableMonitor <p>是否禁用会话监控。0-不禁用；1-禁用会话，仅展示中断；2-禁用会话，不展示中断</p>
     * @param float $RealTimeBandwidthIn <p>实时入带宽，单位Mbps</p>
     * @param float $RealTimeBandwidthOut <p>实时出带宽，单位Mbps</p>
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
        if (array_key_exists("UserName",$param) and $param["UserName"] !== null) {
            $this->UserName = $param["UserName"];
        }

        if (array_key_exists("RealName",$param) and $param["RealName"] !== null) {
            $this->RealName = $param["RealName"];
        }

        if (array_key_exists("Account",$param) and $param["Account"] !== null) {
            $this->Account = $param["Account"];
        }

        if (array_key_exists("StartTime",$param) and $param["StartTime"] !== null) {
            $this->StartTime = $param["StartTime"];
        }

        if (array_key_exists("EndTime",$param) and $param["EndTime"] !== null) {
            $this->EndTime = $param["EndTime"];
        }

        if (array_key_exists("Size",$param) and $param["Size"] !== null) {
            $this->Size = $param["Size"];
        }

        if (array_key_exists("InstanceId",$param) and $param["InstanceId"] !== null) {
            $this->InstanceId = $param["InstanceId"];
        }

        if (array_key_exists("DeviceName",$param) and $param["DeviceName"] !== null) {
            $this->DeviceName = $param["DeviceName"];
        }

        if (array_key_exists("PrivateIp",$param) and $param["PrivateIp"] !== null) {
            $this->PrivateIp = $param["PrivateIp"];
        }

        if (array_key_exists("PublicIp",$param) and $param["PublicIp"] !== null) {
            $this->PublicIp = $param["PublicIp"];
        }

        if (array_key_exists("FromIp",$param) and $param["FromIp"] !== null) {
            $this->FromIp = $param["FromIp"];
        }

        if (array_key_exists("Duration",$param) and $param["Duration"] !== null) {
            $this->Duration = $param["Duration"];
        }

        if (array_key_exists("Count",$param) and $param["Count"] !== null) {
            $this->Count = $param["Count"];
        }

        if (array_key_exists("DangerCount",$param) and $param["DangerCount"] !== null) {
            $this->DangerCount = $param["DangerCount"];
        }

        if (array_key_exists("Status",$param) and $param["Status"] !== null) {
            $this->Status = $param["Status"];
        }

        if (array_key_exists("Id",$param) and $param["Id"] !== null) {
            $this->Id = $param["Id"];
        }

        if (array_key_exists("ApCode",$param) and $param["ApCode"] !== null) {
            $this->ApCode = $param["ApCode"];
        }

        if (array_key_exists("Protocol",$param) and $param["Protocol"] !== null) {
            $this->Protocol = $param["Protocol"];
        }

        if (array_key_exists("AppAssetKind",$param) and $param["AppAssetKind"] !== null) {
            $this->AppAssetKind = $param["AppAssetKind"];
        }

        if (array_key_exists("AppAssetUrl",$param) and $param["AppAssetUrl"] !== null) {
            $this->AppAssetUrl = $param["AppAssetUrl"];
        }

        if (array_key_exists("ReplayType",$param) and $param["ReplayType"] !== null) {
            $this->ReplayType = $param["ReplayType"];
        }

        if (array_key_exists("DeviceKind",$param) and $param["DeviceKind"] !== null) {
            $this->DeviceKind = $param["DeviceKind"];
        }

        if (array_key_exists("Namespace",$param) and $param["Namespace"] !== null) {
            $this->Namespace = $param["Namespace"];
        }

        if (array_key_exists("Workload",$param) and $param["Workload"] !== null) {
            $this->Workload = $param["Workload"];
        }

        if (array_key_exists("PodName",$param) and $param["PodName"] !== null) {
            $this->PodName = $param["PodName"];
        }

        if (array_key_exists("Mode",$param) and $param["Mode"] !== null) {
            $this->Mode = $param["Mode"];
        }

        if (array_key_exists("DisableMonitor",$param) and $param["DisableMonitor"] !== null) {
            $this->DisableMonitor = $param["DisableMonitor"];
        }

        if (array_key_exists("RealTimeBandwidthIn",$param) and $param["RealTimeBandwidthIn"] !== null) {
            $this->RealTimeBandwidthIn = $param["RealTimeBandwidthIn"];
        }

        if (array_key_exists("RealTimeBandwidthOut",$param) and $param["RealTimeBandwidthOut"] !== null) {
            $this->RealTimeBandwidthOut = $param["RealTimeBandwidthOut"];
        }
    }
}
