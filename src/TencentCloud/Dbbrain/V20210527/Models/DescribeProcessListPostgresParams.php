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
namespace TencentCloud\Dbbrain\V20210527\Models;
use TencentCloud\Common\AbstractModel;

/**
 * PostgreSQL 产品会话查询特有参数。
 *
 * @method string getState() 获取<p>会话状态过滤条件。</p>
 * @method void setState(string $State) 设置<p>会话状态过滤条件。</p>
 * @method integer getPid() 获取<p>进程ID过滤条件。</p>
 * @method void setPid(integer $Pid) 设置<p>进程ID过滤条件。</p>
 * @method string getHost() 获取<p>主机地址过滤条件。</p>
 * @method void setHost(string $Host) 设置<p>主机地址过滤条件。</p>
 * @method string getDbName() 获取<p>数据库名过滤条件。</p>
 * @method void setDbName(string $DbName) 设置<p>数据库名过滤条件。</p>
 * @method string getUserName() 获取<p>用户名过滤条件。</p>
 * @method void setUserName(string $UserName) 设置<p>用户名过滤条件。</p>
 * @method string getInfo() 获取<p>SQL信息过滤条件。</p>
 * @method void setInfo(string $Info) 设置<p>SQL信息过滤条件。</p>
 * @method string getAppName() 获取<p>应用名过滤条件。</p>
 * @method void setAppName(string $AppName) 设置<p>应用名过滤条件。</p>
 * @method string getStatementStart() 获取<p>语句开始时间过滤条件。</p>
 * @method void setStatementStart(string $StatementStart) 设置<p>语句开始时间过滤条件。</p>
 */
class DescribeProcessListPostgresParams extends AbstractModel
{
    /**
     * @var string <p>会话状态过滤条件。</p>
     */
    public $State;

    /**
     * @var integer <p>进程ID过滤条件。</p>
     */
    public $Pid;

    /**
     * @var string <p>主机地址过滤条件。</p>
     */
    public $Host;

    /**
     * @var string <p>数据库名过滤条件。</p>
     */
    public $DbName;

    /**
     * @var string <p>用户名过滤条件。</p>
     */
    public $UserName;

    /**
     * @var string <p>SQL信息过滤条件。</p>
     */
    public $Info;

    /**
     * @var string <p>应用名过滤条件。</p>
     */
    public $AppName;

    /**
     * @var string <p>语句开始时间过滤条件。</p>
     */
    public $StatementStart;

    /**
     * @param string $State <p>会话状态过滤条件。</p>
     * @param integer $Pid <p>进程ID过滤条件。</p>
     * @param string $Host <p>主机地址过滤条件。</p>
     * @param string $DbName <p>数据库名过滤条件。</p>
     * @param string $UserName <p>用户名过滤条件。</p>
     * @param string $Info <p>SQL信息过滤条件。</p>
     * @param string $AppName <p>应用名过滤条件。</p>
     * @param string $StatementStart <p>语句开始时间过滤条件。</p>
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
        if (array_key_exists("State",$param) and $param["State"] !== null) {
            $this->State = $param["State"];
        }

        if (array_key_exists("Pid",$param) and $param["Pid"] !== null) {
            $this->Pid = $param["Pid"];
        }

        if (array_key_exists("Host",$param) and $param["Host"] !== null) {
            $this->Host = $param["Host"];
        }

        if (array_key_exists("DbName",$param) and $param["DbName"] !== null) {
            $this->DbName = $param["DbName"];
        }

        if (array_key_exists("UserName",$param) and $param["UserName"] !== null) {
            $this->UserName = $param["UserName"];
        }

        if (array_key_exists("Info",$param) and $param["Info"] !== null) {
            $this->Info = $param["Info"];
        }

        if (array_key_exists("AppName",$param) and $param["AppName"] !== null) {
            $this->AppName = $param["AppName"];
        }

        if (array_key_exists("StatementStart",$param) and $param["StatementStart"] !== null) {
            $this->StatementStart = $param["StatementStart"];
        }
    }
}
