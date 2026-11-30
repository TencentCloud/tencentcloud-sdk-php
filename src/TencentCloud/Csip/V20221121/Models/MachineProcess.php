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
 * 主机资产指纹-进程
 *
 * @method string getDesc() 获取<p>进程说明</p>
 * @method void setDesc(string $Desc) 设置<p>进程说明</p>
 * @method integer getFirstTime() 获取<p>首次采集时间（Unix时间戳）</p>
 * @method void setFirstTime(integer $FirstTime) 设置<p>首次采集时间（Unix时间戳）</p>
 * @method string getGroupName() 获取<p>所属分组</p>
 * @method void setGroupName(string $GroupName) 设置<p>所属分组</p>
 * @method integer getHasSign() 获取<p>数字签名，取值：0-无，1-有</p>
 * @method void setHasSign(integer $HasSign) 设置<p>数字签名，取值：0-无，1-有</p>
 * @method integer getInstallByPackage() 获取<p>是否包安装，取值：0-否，1-是</p>
 * @method void setInstallByPackage(integer $InstallByPackage) 设置<p>是否包安装，取值：0-否，1-是</p>
 * @method integer getIsNew() 获取<p>是否新增</p>
 * @method void setIsNew(integer $IsNew) 设置<p>是否新增</p>
 * @method MachineBaseInfo getMachineInfo() 获取<p>主机基本信息</p>
 * @method void setMachineInfo(MachineBaseInfo $MachineInfo) 设置<p>主机基本信息</p>
 * @method string getMd5() 获取<p>进程MD5</p>
 * @method void setMd5(string $Md5) 设置<p>进程MD5</p>
 * @method string getName() 获取<p>名称</p>
 * @method void setName(string $Name) 设置<p>名称</p>
 * @method string getPackageName() 获取<p>软件包名</p>
 * @method void setPackageName(string $PackageName) 设置<p>软件包名</p>
 * @method string getParam() 获取<p>启动参数</p>
 * @method void setParam(string $Param) 设置<p>启动参数</p>
 * @method string getParentProcessName() 获取<p>父进程名</p>
 * @method void setParentProcessName(string $ParentProcessName) 设置<p>父进程名</p>
 * @method string getPath() 获取<p>路径</p>
 * @method void setPath(string $Path) 设置<p>路径</p>
 * @method string getPid() 获取<p>进程ID</p>
 * @method void setPid(string $Pid) 设置<p>进程ID</p>
 * @method string getPpid() 获取<p>父进程PID</p>
 * @method void setPpid(string $Ppid) 设置<p>父进程PID</p>
 * @method integer getStartTime() 获取<p>启动时间（Unix时间戳）</p>
 * @method void setStartTime(integer $StartTime) 设置<p>启动时间（Unix时间戳）</p>
 * @method string getTty() 获取<p>TTY</p>
 * @method void setTty(string $Tty) 设置<p>TTY</p>
 * @method string getType() 获取<p>进程状态</p>
 * @method void setType(string $Type) 设置<p>进程状态</p>
 * @method integer getUpdateTime() 获取<p>数据更新时间（Unix时间戳）</p>
 * @method void setUpdateTime(integer $UpdateTime) 设置<p>数据更新时间（Unix时间戳）</p>
 * @method string getUser() 获取<p>用户</p>
 * @method void setUser(string $User) 设置<p>用户</p>
 * @method string getVersion() 获取<p>版本</p>
 * @method void setVersion(string $Version) 设置<p>版本</p>
 */
class MachineProcess extends AbstractModel
{
    /**
     * @var string <p>进程说明</p>
     */
    public $Desc;

    /**
     * @var integer <p>首次采集时间（Unix时间戳）</p>
     */
    public $FirstTime;

    /**
     * @var string <p>所属分组</p>
     */
    public $GroupName;

    /**
     * @var integer <p>数字签名，取值：0-无，1-有</p>
     */
    public $HasSign;

    /**
     * @var integer <p>是否包安装，取值：0-否，1-是</p>
     */
    public $InstallByPackage;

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
     * @var string <p>名称</p>
     */
    public $Name;

    /**
     * @var string <p>软件包名</p>
     */
    public $PackageName;

    /**
     * @var string <p>启动参数</p>
     */
    public $Param;

    /**
     * @var string <p>父进程名</p>
     */
    public $ParentProcessName;

    /**
     * @var string <p>路径</p>
     */
    public $Path;

    /**
     * @var string <p>进程ID</p>
     */
    public $Pid;

    /**
     * @var string <p>父进程PID</p>
     */
    public $Ppid;

    /**
     * @var integer <p>启动时间（Unix时间戳）</p>
     */
    public $StartTime;

    /**
     * @var string <p>TTY</p>
     */
    public $Tty;

    /**
     * @var string <p>进程状态</p>
     */
    public $Type;

    /**
     * @var integer <p>数据更新时间（Unix时间戳）</p>
     */
    public $UpdateTime;

    /**
     * @var string <p>用户</p>
     */
    public $User;

    /**
     * @var string <p>版本</p>
     */
    public $Version;

    /**
     * @param string $Desc <p>进程说明</p>
     * @param integer $FirstTime <p>首次采集时间（Unix时间戳）</p>
     * @param string $GroupName <p>所属分组</p>
     * @param integer $HasSign <p>数字签名，取值：0-无，1-有</p>
     * @param integer $InstallByPackage <p>是否包安装，取值：0-否，1-是</p>
     * @param integer $IsNew <p>是否新增</p>
     * @param MachineBaseInfo $MachineInfo <p>主机基本信息</p>
     * @param string $Md5 <p>进程MD5</p>
     * @param string $Name <p>名称</p>
     * @param string $PackageName <p>软件包名</p>
     * @param string $Param <p>启动参数</p>
     * @param string $ParentProcessName <p>父进程名</p>
     * @param string $Path <p>路径</p>
     * @param string $Pid <p>进程ID</p>
     * @param string $Ppid <p>父进程PID</p>
     * @param integer $StartTime <p>启动时间（Unix时间戳）</p>
     * @param string $Tty <p>TTY</p>
     * @param string $Type <p>进程状态</p>
     * @param integer $UpdateTime <p>数据更新时间（Unix时间戳）</p>
     * @param string $User <p>用户</p>
     * @param string $Version <p>版本</p>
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
        if (array_key_exists("Desc",$param) and $param["Desc"] !== null) {
            $this->Desc = $param["Desc"];
        }

        if (array_key_exists("FirstTime",$param) and $param["FirstTime"] !== null) {
            $this->FirstTime = $param["FirstTime"];
        }

        if (array_key_exists("GroupName",$param) and $param["GroupName"] !== null) {
            $this->GroupName = $param["GroupName"];
        }

        if (array_key_exists("HasSign",$param) and $param["HasSign"] !== null) {
            $this->HasSign = $param["HasSign"];
        }

        if (array_key_exists("InstallByPackage",$param) and $param["InstallByPackage"] !== null) {
            $this->InstallByPackage = $param["InstallByPackage"];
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

        if (array_key_exists("Name",$param) and $param["Name"] !== null) {
            $this->Name = $param["Name"];
        }

        if (array_key_exists("PackageName",$param) and $param["PackageName"] !== null) {
            $this->PackageName = $param["PackageName"];
        }

        if (array_key_exists("Param",$param) and $param["Param"] !== null) {
            $this->Param = $param["Param"];
        }

        if (array_key_exists("ParentProcessName",$param) and $param["ParentProcessName"] !== null) {
            $this->ParentProcessName = $param["ParentProcessName"];
        }

        if (array_key_exists("Path",$param) and $param["Path"] !== null) {
            $this->Path = $param["Path"];
        }

        if (array_key_exists("Pid",$param) and $param["Pid"] !== null) {
            $this->Pid = $param["Pid"];
        }

        if (array_key_exists("Ppid",$param) and $param["Ppid"] !== null) {
            $this->Ppid = $param["Ppid"];
        }

        if (array_key_exists("StartTime",$param) and $param["StartTime"] !== null) {
            $this->StartTime = $param["StartTime"];
        }

        if (array_key_exists("Tty",$param) and $param["Tty"] !== null) {
            $this->Tty = $param["Tty"];
        }

        if (array_key_exists("Type",$param) and $param["Type"] !== null) {
            $this->Type = $param["Type"];
        }

        if (array_key_exists("UpdateTime",$param) and $param["UpdateTime"] !== null) {
            $this->UpdateTime = $param["UpdateTime"];
        }

        if (array_key_exists("User",$param) and $param["User"] !== null) {
            $this->User = $param["User"];
        }

        if (array_key_exists("Version",$param) and $param["Version"] !== null) {
            $this->Version = $param["Version"];
        }
    }
}
