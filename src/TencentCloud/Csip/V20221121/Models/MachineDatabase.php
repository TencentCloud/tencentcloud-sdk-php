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
 * 主机资产指纹-数据库
 *
 * @method string getBindIp() 获取<p>绑定IP</p>
 * @method void setBindIp(string $BindIp) 设置<p>绑定IP</p>
 * @method string getConfigPath() 获取<p>配置文件路径</p>
 * @method void setConfigPath(string $ConfigPath) 设置<p>配置文件路径</p>
 * @method string getDataPath() 获取<p>数据路径</p>
 * @method void setDataPath(string $DataPath) 设置<p>数据路径</p>
 * @method string getDatabaseId() 获取<p>数据库ID</p>
 * @method void setDatabaseId(string $DatabaseId) 设置<p>数据库ID</p>
 * @method integer getFirstTime() 获取<p>首次采集时间（Unix时间戳）</p>
 * @method void setFirstTime(integer $FirstTime) 设置<p>首次采集时间（Unix时间戳）</p>
 * @method string getGroupName() 获取<p>所属分组</p>
 * @method void setGroupName(string $GroupName) 设置<p>所属分组</p>
 * @method integer getIsNew() 获取<p>是否新增</p>
 * @method void setIsNew(integer $IsNew) 设置<p>是否新增</p>
 * @method string getLogPath() 获取<p>日志文件路径</p>
 * @method void setLogPath(string $LogPath) 设置<p>日志文件路径</p>
 * @method MachineBaseInfo getMachineInfo() 获取<p>主机基本信息</p>
 * @method void setMachineInfo(MachineBaseInfo $MachineInfo) 设置<p>主机基本信息</p>
 * @method string getName() 获取<p>名称</p>
 * @method void setName(string $Name) 设置<p>名称</p>
 * @method string getPort() 获取<p>端口</p>
 * @method void setPort(string $Port) 设置<p>端口</p>
 * @method string getProto() 获取<p>协议</p>
 * @method void setProto(string $Proto) 设置<p>协议</p>
 * @method integer getUpdateTime() 获取<p>数据更新时间（Unix时间戳）</p>
 * @method void setUpdateTime(integer $UpdateTime) 设置<p>数据更新时间（Unix时间戳）</p>
 * @method string getUser() 获取<p>运行用户</p>
 * @method void setUser(string $User) 设置<p>运行用户</p>
 * @method string getVersion() 获取<p>版本</p>
 * @method void setVersion(string $Version) 设置<p>版本</p>
 */
class MachineDatabase extends AbstractModel
{
    /**
     * @var string <p>绑定IP</p>
     */
    public $BindIp;

    /**
     * @var string <p>配置文件路径</p>
     */
    public $ConfigPath;

    /**
     * @var string <p>数据路径</p>
     */
    public $DataPath;

    /**
     * @var string <p>数据库ID</p>
     */
    public $DatabaseId;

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
     * @var string <p>日志文件路径</p>
     */
    public $LogPath;

    /**
     * @var MachineBaseInfo <p>主机基本信息</p>
     */
    public $MachineInfo;

    /**
     * @var string <p>名称</p>
     */
    public $Name;

    /**
     * @var string <p>端口</p>
     */
    public $Port;

    /**
     * @var string <p>协议</p>
     */
    public $Proto;

    /**
     * @var integer <p>数据更新时间（Unix时间戳）</p>
     */
    public $UpdateTime;

    /**
     * @var string <p>运行用户</p>
     */
    public $User;

    /**
     * @var string <p>版本</p>
     */
    public $Version;

    /**
     * @param string $BindIp <p>绑定IP</p>
     * @param string $ConfigPath <p>配置文件路径</p>
     * @param string $DataPath <p>数据路径</p>
     * @param string $DatabaseId <p>数据库ID</p>
     * @param integer $FirstTime <p>首次采集时间（Unix时间戳）</p>
     * @param string $GroupName <p>所属分组</p>
     * @param integer $IsNew <p>是否新增</p>
     * @param string $LogPath <p>日志文件路径</p>
     * @param MachineBaseInfo $MachineInfo <p>主机基本信息</p>
     * @param string $Name <p>名称</p>
     * @param string $Port <p>端口</p>
     * @param string $Proto <p>协议</p>
     * @param integer $UpdateTime <p>数据更新时间（Unix时间戳）</p>
     * @param string $User <p>运行用户</p>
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
        if (array_key_exists("BindIp",$param) and $param["BindIp"] !== null) {
            $this->BindIp = $param["BindIp"];
        }

        if (array_key_exists("ConfigPath",$param) and $param["ConfigPath"] !== null) {
            $this->ConfigPath = $param["ConfigPath"];
        }

        if (array_key_exists("DataPath",$param) and $param["DataPath"] !== null) {
            $this->DataPath = $param["DataPath"];
        }

        if (array_key_exists("DatabaseId",$param) and $param["DatabaseId"] !== null) {
            $this->DatabaseId = $param["DatabaseId"];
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

        if (array_key_exists("LogPath",$param) and $param["LogPath"] !== null) {
            $this->LogPath = $param["LogPath"];
        }

        if (array_key_exists("MachineInfo",$param) and $param["MachineInfo"] !== null) {
            $this->MachineInfo = new MachineBaseInfo();
            $this->MachineInfo->deserialize($param["MachineInfo"]);
        }

        if (array_key_exists("Name",$param) and $param["Name"] !== null) {
            $this->Name = $param["Name"];
        }

        if (array_key_exists("Port",$param) and $param["Port"] !== null) {
            $this->Port = $param["Port"];
        }

        if (array_key_exists("Proto",$param) and $param["Proto"] !== null) {
            $this->Proto = $param["Proto"];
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
