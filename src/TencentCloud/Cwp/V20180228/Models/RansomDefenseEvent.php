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
namespace TencentCloud\Cwp\V20180228\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 防勒索诱饵篡改事件
 *
 * @method integer getId() 获取<p>事件id</p>
 * @method void setId(integer $Id) 设置<p>事件id</p>
 * @method string getUuid() 获取<p>主机uuid</p>
 * @method void setUuid(string $Uuid) 设置<p>主机uuid</p>
 * @method string getQuuid() 获取<p>cvm uuid</p>
 * @method void setQuuid(string $Quuid) 设置<p>cvm uuid</p>
 * @method string getHostName() 获取<p>主机名称</p>
 * @method void setHostName(string $HostName) 设置<p>主机名称</p>
 * @method integer getStatus() 获取<p>事件状态 0待处理，1已处理，2已信任，3处理中，4已恢复备份</p>
 * @method void setStatus(integer $Status) 设置<p>事件状态 0待处理，1已处理，2已信任，3处理中，4已恢复备份</p>
 * @method string getBaitFilePath() 获取<p>被篡改文件路径</p>
 * @method void setBaitFilePath(string $BaitFilePath) 设置<p>被篡改文件路径</p>
 * @method string getFilePath() 获取<p>恶意文件路径</p>
 * @method void setFilePath(string $FilePath) 设置<p>恶意文件路径</p>
 * @method integer getPid() 获取<p>恶意进程id</p>
 * @method void setPid(integer $Pid) 设置<p>恶意进程id</p>
 * @method string getPidParam() 获取<p>恶意进程参数</p>
 * @method void setPidParam(string $PidParam) 设置<p>恶意进程参数</p>
 * @method integer getFileSize() 获取<p>恶意文件大小</p>
 * @method void setFileSize(integer $FileSize) 设置<p>恶意文件大小</p>
 * @method string getFileMd5() 获取<p>恶意文件md5</p>
 * @method void setFileMd5(string $FileMd5) 设置<p>恶意文件md5</p>
 * @method integer getType() 获取<p>事件类型：0加密勒索，1文件篡改</p>
 * @method void setType(integer $Type) 设置<p>事件类型：0加密勒索，1文件篡改</p>
 * @method string getCreateTime() 获取<p>事件发送时间</p>
 * @method void setCreateTime(string $CreateTime) 设置<p>事件发送时间</p>
 * @method string getInstanceId() 获取<p>cvm 实例id</p>
 * @method void setInstanceId(string $InstanceId) 设置<p>cvm 实例id</p>
 * @method string getModifyTime() 获取<p>事件修改事件</p>
 * @method void setModifyTime(string $ModifyTime) 设置<p>事件修改事件</p>
 * @method integer getStrategyId() 获取<p>策略id</p>
 * @method void setStrategyId(integer $StrategyId) 设置<p>策略id</p>
 * @method string getStrategyName() 获取<p>策略名称</p>
 * @method void setStrategyName(string $StrategyName) 设置<p>策略名称</p>
 * @method string getHostIp() 获取<p>主机外网ip</p>
 * @method void setHostIp(string $HostIp) 设置<p>主机外网ip</p>
 * @method string getWanIp() 获取<p>主机内网ip</p>
 * @method void setWanIp(string $WanIp) 设置<p>主机内网ip</p>
 * @method string getPsTree() 获取<p>进程树 base64 json</p>
 * @method void setPsTree(string $PsTree) 设置<p>进程树 base64 json</p>
 * @method string getProcessStartTime() 获取<p>进程启动时间</p>
 * @method void setProcessStartTime(string $ProcessStartTime) 设置<p>进程启动时间</p>
 * @method integer getSnapshotNum() 获取<p>主机拥有快照备份数</p>
 * @method void setSnapshotNum(integer $SnapshotNum) 设置<p>主机拥有快照备份数</p>
 */
class RansomDefenseEvent extends AbstractModel
{
    /**
     * @var integer <p>事件id</p>
     */
    public $Id;

    /**
     * @var string <p>主机uuid</p>
     */
    public $Uuid;

    /**
     * @var string <p>cvm uuid</p>
     */
    public $Quuid;

    /**
     * @var string <p>主机名称</p>
     */
    public $HostName;

    /**
     * @var integer <p>事件状态 0待处理，1已处理，2已信任，3处理中，4已恢复备份</p>
     */
    public $Status;

    /**
     * @var string <p>被篡改文件路径</p>
     */
    public $BaitFilePath;

    /**
     * @var string <p>恶意文件路径</p>
     */
    public $FilePath;

    /**
     * @var integer <p>恶意进程id</p>
     */
    public $Pid;

    /**
     * @var string <p>恶意进程参数</p>
     */
    public $PidParam;

    /**
     * @var integer <p>恶意文件大小</p>
     */
    public $FileSize;

    /**
     * @var string <p>恶意文件md5</p>
     */
    public $FileMd5;

    /**
     * @var integer <p>事件类型：0加密勒索，1文件篡改</p>
     */
    public $Type;

    /**
     * @var string <p>事件发送时间</p>
     */
    public $CreateTime;

    /**
     * @var string <p>cvm 实例id</p>
     */
    public $InstanceId;

    /**
     * @var string <p>事件修改事件</p>
     */
    public $ModifyTime;

    /**
     * @var integer <p>策略id</p>
     */
    public $StrategyId;

    /**
     * @var string <p>策略名称</p>
     */
    public $StrategyName;

    /**
     * @var string <p>主机外网ip</p>
     */
    public $HostIp;

    /**
     * @var string <p>主机内网ip</p>
     */
    public $WanIp;

    /**
     * @var string <p>进程树 base64 json</p>
     */
    public $PsTree;

    /**
     * @var string <p>进程启动时间</p>
     */
    public $ProcessStartTime;

    /**
     * @var integer <p>主机拥有快照备份数</p>
     */
    public $SnapshotNum;

    /**
     * @param integer $Id <p>事件id</p>
     * @param string $Uuid <p>主机uuid</p>
     * @param string $Quuid <p>cvm uuid</p>
     * @param string $HostName <p>主机名称</p>
     * @param integer $Status <p>事件状态 0待处理，1已处理，2已信任，3处理中，4已恢复备份</p>
     * @param string $BaitFilePath <p>被篡改文件路径</p>
     * @param string $FilePath <p>恶意文件路径</p>
     * @param integer $Pid <p>恶意进程id</p>
     * @param string $PidParam <p>恶意进程参数</p>
     * @param integer $FileSize <p>恶意文件大小</p>
     * @param string $FileMd5 <p>恶意文件md5</p>
     * @param integer $Type <p>事件类型：0加密勒索，1文件篡改</p>
     * @param string $CreateTime <p>事件发送时间</p>
     * @param string $InstanceId <p>cvm 实例id</p>
     * @param string $ModifyTime <p>事件修改事件</p>
     * @param integer $StrategyId <p>策略id</p>
     * @param string $StrategyName <p>策略名称</p>
     * @param string $HostIp <p>主机外网ip</p>
     * @param string $WanIp <p>主机内网ip</p>
     * @param string $PsTree <p>进程树 base64 json</p>
     * @param string $ProcessStartTime <p>进程启动时间</p>
     * @param integer $SnapshotNum <p>主机拥有快照备份数</p>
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
        if (array_key_exists("Id",$param) and $param["Id"] !== null) {
            $this->Id = $param["Id"];
        }

        if (array_key_exists("Uuid",$param) and $param["Uuid"] !== null) {
            $this->Uuid = $param["Uuid"];
        }

        if (array_key_exists("Quuid",$param) and $param["Quuid"] !== null) {
            $this->Quuid = $param["Quuid"];
        }

        if (array_key_exists("HostName",$param) and $param["HostName"] !== null) {
            $this->HostName = $param["HostName"];
        }

        if (array_key_exists("Status",$param) and $param["Status"] !== null) {
            $this->Status = $param["Status"];
        }

        if (array_key_exists("BaitFilePath",$param) and $param["BaitFilePath"] !== null) {
            $this->BaitFilePath = $param["BaitFilePath"];
        }

        if (array_key_exists("FilePath",$param) and $param["FilePath"] !== null) {
            $this->FilePath = $param["FilePath"];
        }

        if (array_key_exists("Pid",$param) and $param["Pid"] !== null) {
            $this->Pid = $param["Pid"];
        }

        if (array_key_exists("PidParam",$param) and $param["PidParam"] !== null) {
            $this->PidParam = $param["PidParam"];
        }

        if (array_key_exists("FileSize",$param) and $param["FileSize"] !== null) {
            $this->FileSize = $param["FileSize"];
        }

        if (array_key_exists("FileMd5",$param) and $param["FileMd5"] !== null) {
            $this->FileMd5 = $param["FileMd5"];
        }

        if (array_key_exists("Type",$param) and $param["Type"] !== null) {
            $this->Type = $param["Type"];
        }

        if (array_key_exists("CreateTime",$param) and $param["CreateTime"] !== null) {
            $this->CreateTime = $param["CreateTime"];
        }

        if (array_key_exists("InstanceId",$param) and $param["InstanceId"] !== null) {
            $this->InstanceId = $param["InstanceId"];
        }

        if (array_key_exists("ModifyTime",$param) and $param["ModifyTime"] !== null) {
            $this->ModifyTime = $param["ModifyTime"];
        }

        if (array_key_exists("StrategyId",$param) and $param["StrategyId"] !== null) {
            $this->StrategyId = $param["StrategyId"];
        }

        if (array_key_exists("StrategyName",$param) and $param["StrategyName"] !== null) {
            $this->StrategyName = $param["StrategyName"];
        }

        if (array_key_exists("HostIp",$param) and $param["HostIp"] !== null) {
            $this->HostIp = $param["HostIp"];
        }

        if (array_key_exists("WanIp",$param) and $param["WanIp"] !== null) {
            $this->WanIp = $param["WanIp"];
        }

        if (array_key_exists("PsTree",$param) and $param["PsTree"] !== null) {
            $this->PsTree = $param["PsTree"];
        }

        if (array_key_exists("ProcessStartTime",$param) and $param["ProcessStartTime"] !== null) {
            $this->ProcessStartTime = $param["ProcessStartTime"];
        }

        if (array_key_exists("SnapshotNum",$param) and $param["SnapshotNum"] !== null) {
            $this->SnapshotNum = $param["SnapshotNum"];
        }
    }
}
