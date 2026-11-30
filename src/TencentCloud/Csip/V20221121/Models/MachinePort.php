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
 * 主机资产指纹-端口
 *
 * @method string getBindIp() 获取<p>绑定IP</p>
 * @method void setBindIp(string $BindIp) 设置<p>绑定IP</p>
 * @method integer getFirstTime() 获取<p>首次采集时间（Unix时间戳）</p>
 * @method void setFirstTime(integer $FirstTime) 设置<p>首次采集时间（Unix时间戳）</p>
 * @method string getGroupName() 获取<p>所属分组</p>
 * @method void setGroupName(string $GroupName) 设置<p>所属分组</p>
 * @method integer getIsNew() 获取<p>是否新增</p>
 * @method void setIsNew(integer $IsNew) 设置<p>是否新增</p>
 * @method MachineBaseInfo getMachineInfo() 获取<p>主机基本信息</p>
 * @method void setMachineInfo(MachineBaseInfo $MachineInfo) 设置<p>主机基本信息</p>
 * @method string getMd5() 获取<p>进程MD5</p>
 * @method void setMd5(string $Md5) 设置<p>进程MD5</p>
 * @method string getParam() 获取<p>启动参数</p>
 * @method void setParam(string $Param) 设置<p>启动参数</p>
 * @method string getParentProcessName() 获取<p>父进程名</p>
 * @method void setParentProcessName(string $ParentProcessName) 设置<p>父进程名</p>
 * @method string getPid() 获取<p>进程ID</p>
 * @method void setPid(string $Pid) 设置<p>进程ID</p>
 * @method string getPort() 获取<p>端口</p>
 * @method void setPort(string $Port) 设置<p>端口</p>
 * @method string getPpid() 获取<p>父进程PID</p>
 * @method void setPpid(string $Ppid) 设置<p>父进程PID</p>
 * @method string getProcessName() 获取<p>进程名称</p>
 * @method void setProcessName(string $ProcessName) 设置<p>进程名称</p>
 * @method string getProcessPath() 获取<p>进程路径</p>
 * @method void setProcessPath(string $ProcessPath) 设置<p>进程路径</p>
 * @method string getProcessVersion() 获取<p>进程版本</p>
 * @method void setProcessVersion(string $ProcessVersion) 设置<p>进程版本</p>
 * @method string getProto() 获取<p>协议</p>
 * @method void setProto(string $Proto) 设置<p>协议</p>
 * @method integer getStartTime() 获取<p>启动时间（Unix时间戳）</p>
 * @method void setStartTime(integer $StartTime) 设置<p>启动时间（Unix时间戳）</p>
 * @method string getTeletype() 获取<p>TTY</p>
 * @method void setTeletype(string $Teletype) 设置<p>TTY</p>
 * @method integer getUpdateTime() 获取<p>数据更新时间（Unix时间戳）</p>
 * @method void setUpdateTime(integer $UpdateTime) 设置<p>数据更新时间（Unix时间戳）</p>
 * @method string getUser() 获取<p>运行用户</p>
 * @method void setUser(string $User) 设置<p>运行用户</p>
 */
class MachinePort extends AbstractModel
{
    /**
     * @var string <p>绑定IP</p>
     */
    public $BindIp;

    /**
     * @var integer <p>首次采集时间（Unix时间戳）</p>
     */
    public $FirstTime;

    /**
     * @var string <p>所属分组</p>
     */
    public $GroupName;

    /**
     * @var integer <p>是否新增</p>
     */
    public $IsNew;

    /**
     * @var MachineBaseInfo <p>主机基本信息</p>
     */
    public $MachineInfo;

    /**
     * @var string <p>进程MD5</p>
     */
    public $Md5;

    /**
     * @var string <p>启动参数</p>
     */
    public $Param;

    /**
     * @var string <p>父进程名</p>
     */
    public $ParentProcessName;

    /**
     * @var string <p>进程ID</p>
     */
    public $Pid;

    /**
     * @var string <p>端口</p>
     */
    public $Port;

    /**
     * @var string <p>父进程PID</p>
     */
    public $Ppid;

    /**
     * @var string <p>进程名称</p>
     */
    public $ProcessName;

    /**
     * @var string <p>进程路径</p>
     */
    public $ProcessPath;

    /**
     * @var string <p>进程版本</p>
     */
    public $ProcessVersion;

    /**
     * @var string <p>协议</p>
     */
    public $Proto;

    /**
     * @var integer <p>启动时间（Unix时间戳）</p>
     */
    public $StartTime;

    /**
     * @var string <p>TTY</p>
     */
    public $Teletype;

    /**
     * @var integer <p>数据更新时间（Unix时间戳）</p>
     */
    public $UpdateTime;

    /**
     * @var string <p>运行用户</p>
     */
    public $User;

    /**
     * @param string $BindIp <p>绑定IP</p>
     * @param integer $FirstTime <p>首次采集时间（Unix时间戳）</p>
     * @param string $GroupName <p>所属分组</p>
     * @param integer $IsNew <p>是否新增</p>
     * @param MachineBaseInfo $MachineInfo <p>主机基本信息</p>
     * @param string $Md5 <p>进程MD5</p>
     * @param string $Param <p>启动参数</p>
     * @param string $ParentProcessName <p>父进程名</p>
     * @param string $Pid <p>进程ID</p>
     * @param string $Port <p>端口</p>
     * @param string $Ppid <p>父进程PID</p>
     * @param string $ProcessName <p>进程名称</p>
     * @param string $ProcessPath <p>进程路径</p>
     * @param string $ProcessVersion <p>进程版本</p>
     * @param string $Proto <p>协议</p>
     * @param integer $StartTime <p>启动时间（Unix时间戳）</p>
     * @param string $Teletype <p>TTY</p>
     * @param integer $UpdateTime <p>数据更新时间（Unix时间戳）</p>
     * @param string $User <p>运行用户</p>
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
        if (array_key_exists("BindIp",$param) and $param["BindIp"] !== null) {
            $this->BindIp = $param["BindIp"];
        }

        if (array_key_exists("FirstTime",$param) and $param["FirstTime"] !== null) {
            $this->FirstTime = $param["FirstTime"];
        }

        if (array_key_exists("GroupName",$param) and $param["GroupName"] !== null) {
            $this->GroupName = $param["GroupName"];
        }

        if (array_key_exists("IsNew",$param) and $param["IsNew"] !== null) {
            $this->IsNew = $param["IsNew"];
        }

        if (array_key_exists("MachineInfo",$param) and $param["MachineInfo"] !== null) {
            $this->MachineInfo = new MachineBaseInfo();
            $this->MachineInfo->deserialize($param["MachineInfo"]);
        }

        if (array_key_exists("Md5",$param) and $param["Md5"] !== null) {
            $this->Md5 = $param["Md5"];
        }

        if (array_key_exists("Param",$param) and $param["Param"] !== null) {
            $this->Param = $param["Param"];
        }

        if (array_key_exists("ParentProcessName",$param) and $param["ParentProcessName"] !== null) {
            $this->ParentProcessName = $param["ParentProcessName"];
        }

        if (array_key_exists("Pid",$param) and $param["Pid"] !== null) {
            $this->Pid = $param["Pid"];
        }

        if (array_key_exists("Port",$param) and $param["Port"] !== null) {
            $this->Port = $param["Port"];
        }

        if (array_key_exists("Ppid",$param) and $param["Ppid"] !== null) {
            $this->Ppid = $param["Ppid"];
        }

        if (array_key_exists("ProcessName",$param) and $param["ProcessName"] !== null) {
            $this->ProcessName = $param["ProcessName"];
        }

        if (array_key_exists("ProcessPath",$param) and $param["ProcessPath"] !== null) {
            $this->ProcessPath = $param["ProcessPath"];
        }

        if (array_key_exists("ProcessVersion",$param) and $param["ProcessVersion"] !== null) {
            $this->ProcessVersion = $param["ProcessVersion"];
        }

        if (array_key_exists("Proto",$param) and $param["Proto"] !== null) {
            $this->Proto = $param["Proto"];
        }

        if (array_key_exists("StartTime",$param) and $param["StartTime"] !== null) {
            $this->StartTime = $param["StartTime"];
        }

        if (array_key_exists("Teletype",$param) and $param["Teletype"] !== null) {
            $this->Teletype = $param["Teletype"];
        }

        if (array_key_exists("UpdateTime",$param) and $param["UpdateTime"] !== null) {
            $this->UpdateTime = $param["UpdateTime"];
        }

        if (array_key_exists("User",$param) and $param["User"] !== null) {
            $this->User = $param["User"];
        }
    }
}
