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
 * 主机资产指纹-账号
 *
 * @method integer getFirstTime() 获取<p>首次采集时间（Unix时间戳）</p>
 * @method void setFirstTime(integer $FirstTime) 设置<p>首次采集时间（Unix时间戳）</p>
 * @method string getGid() 获取<p>GID</p>
 * @method void setGid(string $Gid) 设置<p>GID</p>
 * @method string getHomePath() 获取<p>Home目录</p>
 * @method void setHomePath(string $HomePath) 设置<p>Home目录</p>
 * @method integer getIsDomain() 获取<p>是否域账号</p>
 * @method void setIsDomain(integer $IsDomain) 设置<p>是否域账号</p>
 * @method integer getIsNew() 获取<p>是否新增</p>
 * @method void setIsNew(integer $IsNew) 设置<p>是否新增</p>
 * @method integer getIsRoot() 获取<p>是否root</p>
 * @method void setIsRoot(integer $IsRoot) 设置<p>是否root</p>
 * @method integer getIsSshLogin() 获取<p>是否允许SSH远程登录</p>
 * @method void setIsSshLogin(integer $IsSshLogin) 设置<p>是否允许SSH远程登录</p>
 * @method integer getIsSudo() 获取<p>是否有sudo权限</p>
 * @method void setIsSudo(integer $IsSudo) 设置<p>是否有sudo权限</p>
 * @method integer getLastLoginTime() 获取<p>最近登录时间（Unix时间戳）</p>
 * @method void setLastLoginTime(integer $LastLoginTime) 设置<p>最近登录时间（Unix时间戳）</p>
 * @method string getLoginType() 获取<p>登录方式</p>
 * @method void setLoginType(string $LoginType) 设置<p>登录方式</p>
 * @method MachineBaseInfo getMachineInfo() 获取<p>主机基本信息</p>
 * @method void setMachineInfo(MachineBaseInfo $MachineInfo) 设置<p>主机基本信息</p>
 * @method string getName() 获取<p>名称</p>
 * @method void setName(string $Name) 设置<p>名称</p>
 * @method string getPasswordChangeTime() 获取<p>密码修改时间</p>
 * @method void setPasswordChangeTime(string $PasswordChangeTime) 设置<p>密码修改时间</p>
 * @method string getPasswordDueTime() 获取<p>密码到期时间</p>
 * @method void setPasswordDueTime(string $PasswordDueTime) 设置<p>密码到期时间</p>
 * @method integer getPasswordLockDays() 获取<p>密码锁定时间（天）</p>
 * @method void setPasswordLockDays(integer $PasswordLockDays) 设置<p>密码锁定时间（天）</p>
 * @method integer getPasswordStatus() 获取<p>密码状态</p>
 * @method void setPasswordStatus(integer $PasswordStatus) 设置<p>密码状态</p>
 * @method string getShell() 获取<p>默认shell路径</p>
 * @method void setShell(string $Shell) 设置<p>默认shell路径</p>
 * @method integer getShellLoginStatus() 获取<p>shell登录性</p>
 * @method void setShellLoginStatus(integer $ShellLoginStatus) 设置<p>shell登录性</p>
 * @method string getStatus() 获取<p>状态</p>
 * @method void setStatus(string $Status) 设置<p>状态</p>
 * @method string getUid() 获取<p>UID</p>
 * @method void setUid(string $Uid) 设置<p>UID</p>
 * @method integer getUpdateTime() 获取<p>数据更新时间（Unix时间戳）</p>
 * @method void setUpdateTime(integer $UpdateTime) 设置<p>数据更新时间（Unix时间戳）</p>
 * @method integer getUserType() 获取<p>账号类型，取值：0-访客，1-标准，2-管理员</p>
 * @method void setUserType(integer $UserType) 设置<p>账号类型，取值：0-访客，1-标准，2-管理员</p>
 */
class MachineUser extends AbstractModel
{
    /**
     * @var integer <p>首次采集时间（Unix时间戳）</p>
     */
    public $FirstTime;

    /**
     * @var string <p>GID</p>
     */
    public $Gid;

    /**
     * @var string <p>Home目录</p>
     */
    public $HomePath;

    /**
     * @var integer <p>是否域账号</p>
     */
    public $IsDomain;

    /**
     * @var integer <p>是否新增</p>
     */
    public $IsNew;

    /**
     * @var integer <p>是否root</p>
     */
    public $IsRoot;

    /**
     * @var integer <p>是否允许SSH远程登录</p>
     */
    public $IsSshLogin;

    /**
     * @var integer <p>是否有sudo权限</p>
     */
    public $IsSudo;

    /**
     * @var integer <p>最近登录时间（Unix时间戳）</p>
     */
    public $LastLoginTime;

    /**
     * @var string <p>登录方式</p>
     */
    public $LoginType;

    /**
     * @var MachineBaseInfo <p>主机基本信息</p>
     */
    public $MachineInfo;

    /**
     * @var string <p>名称</p>
     */
    public $Name;

    /**
     * @var string <p>密码修改时间</p>
     */
    public $PasswordChangeTime;

    /**
     * @var string <p>密码到期时间</p>
     */
    public $PasswordDueTime;

    /**
     * @var integer <p>密码锁定时间（天）</p>
     */
    public $PasswordLockDays;

    /**
     * @var integer <p>密码状态</p>
     */
    public $PasswordStatus;

    /**
     * @var string <p>默认shell路径</p>
     */
    public $Shell;

    /**
     * @var integer <p>shell登录性</p>
     */
    public $ShellLoginStatus;

    /**
     * @var string <p>状态</p>
     */
    public $Status;

    /**
     * @var string <p>UID</p>
     */
    public $Uid;

    /**
     * @var integer <p>数据更新时间（Unix时间戳）</p>
     */
    public $UpdateTime;

    /**
     * @var integer <p>账号类型，取值：0-访客，1-标准，2-管理员</p>
     */
    public $UserType;

    /**
     * @param integer $FirstTime <p>首次采集时间（Unix时间戳）</p>
     * @param string $Gid <p>GID</p>
     * @param string $HomePath <p>Home目录</p>
     * @param integer $IsDomain <p>是否域账号</p>
     * @param integer $IsNew <p>是否新增</p>
     * @param integer $IsRoot <p>是否root</p>
     * @param integer $IsSshLogin <p>是否允许SSH远程登录</p>
     * @param integer $IsSudo <p>是否有sudo权限</p>
     * @param integer $LastLoginTime <p>最近登录时间（Unix时间戳）</p>
     * @param string $LoginType <p>登录方式</p>
     * @param MachineBaseInfo $MachineInfo <p>主机基本信息</p>
     * @param string $Name <p>名称</p>
     * @param string $PasswordChangeTime <p>密码修改时间</p>
     * @param string $PasswordDueTime <p>密码到期时间</p>
     * @param integer $PasswordLockDays <p>密码锁定时间（天）</p>
     * @param integer $PasswordStatus <p>密码状态</p>
     * @param string $Shell <p>默认shell路径</p>
     * @param integer $ShellLoginStatus <p>shell登录性</p>
     * @param string $Status <p>状态</p>
     * @param string $Uid <p>UID</p>
     * @param integer $UpdateTime <p>数据更新时间（Unix时间戳）</p>
     * @param integer $UserType <p>账号类型，取值：0-访客，1-标准，2-管理员</p>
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
        if (array_key_exists("FirstTime",$param) and $param["FirstTime"] !== null) {
            $this->FirstTime = $param["FirstTime"];
        }

        if (array_key_exists("Gid",$param) and $param["Gid"] !== null) {
            $this->Gid = $param["Gid"];
        }

        if (array_key_exists("HomePath",$param) and $param["HomePath"] !== null) {
            $this->HomePath = $param["HomePath"];
        }

        if (array_key_exists("IsDomain",$param) and $param["IsDomain"] !== null) {
            $this->IsDomain = $param["IsDomain"];
        }

        if (array_key_exists("IsNew",$param) and $param["IsNew"] !== null) {
            $this->IsNew = $param["IsNew"];
        }

        if (array_key_exists("IsRoot",$param) and $param["IsRoot"] !== null) {
            $this->IsRoot = $param["IsRoot"];
        }

        if (array_key_exists("IsSshLogin",$param) and $param["IsSshLogin"] !== null) {
            $this->IsSshLogin = $param["IsSshLogin"];
        }

        if (array_key_exists("IsSudo",$param) and $param["IsSudo"] !== null) {
            $this->IsSudo = $param["IsSudo"];
        }

        if (array_key_exists("LastLoginTime",$param) and $param["LastLoginTime"] !== null) {
            $this->LastLoginTime = $param["LastLoginTime"];
        }

        if (array_key_exists("LoginType",$param) and $param["LoginType"] !== null) {
            $this->LoginType = $param["LoginType"];
        }

        if (array_key_exists("MachineInfo",$param) and $param["MachineInfo"] !== null) {
            $this->MachineInfo = new MachineBaseInfo();
            $this->MachineInfo->deserialize($param["MachineInfo"]);
        }

        if (array_key_exists("Name",$param) and $param["Name"] !== null) {
            $this->Name = $param["Name"];
        }

        if (array_key_exists("PasswordChangeTime",$param) and $param["PasswordChangeTime"] !== null) {
            $this->PasswordChangeTime = $param["PasswordChangeTime"];
        }

        if (array_key_exists("PasswordDueTime",$param) and $param["PasswordDueTime"] !== null) {
            $this->PasswordDueTime = $param["PasswordDueTime"];
        }

        if (array_key_exists("PasswordLockDays",$param) and $param["PasswordLockDays"] !== null) {
            $this->PasswordLockDays = $param["PasswordLockDays"];
        }

        if (array_key_exists("PasswordStatus",$param) and $param["PasswordStatus"] !== null) {
            $this->PasswordStatus = $param["PasswordStatus"];
        }

        if (array_key_exists("Shell",$param) and $param["Shell"] !== null) {
            $this->Shell = $param["Shell"];
        }

        if (array_key_exists("ShellLoginStatus",$param) and $param["ShellLoginStatus"] !== null) {
            $this->ShellLoginStatus = $param["ShellLoginStatus"];
        }

        if (array_key_exists("Status",$param) and $param["Status"] !== null) {
            $this->Status = $param["Status"];
        }

        if (array_key_exists("Uid",$param) and $param["Uid"] !== null) {
            $this->Uid = $param["Uid"];
        }

        if (array_key_exists("UpdateTime",$param) and $param["UpdateTime"] !== null) {
            $this->UpdateTime = $param["UpdateTime"];
        }

        if (array_key_exists("UserType",$param) and $param["UserType"] !== null) {
            $this->UserType = $param["UserType"];
        }
    }
}
