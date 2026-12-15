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
 * SQL Server 产品会话查询特有参数。列名与 PAAS ExecuteDBBrainQuery SqlNo=2 模板 Filter 白名单对齐（id/user/host/db/command/state/time/info）。
 *
 * @method integer getSessionId() 获取<p>会话ID过滤条件。</p>
 * @method void setSessionId(integer $SessionId) 设置<p>会话ID过滤条件。</p>
 * @method string getHostName() 获取<p>主机名过滤条件，模糊匹配。</p>
 * @method void setHostName(string $HostName) 设置<p>主机名过滤条件，模糊匹配。</p>
 * @method string getLoginName() 获取<p>登录名过滤条件。</p>
 * @method void setLoginName(string $LoginName) 设置<p>登录名过滤条件。</p>
 * @method string getDbName() 获取<p>数据库名过滤条件。</p>
 * @method void setDbName(string $DbName) 设置<p>数据库名过滤条件。</p>
 * @method string getStatus() 获取<p>会话状态过滤条件，如 running / sleeping / suspended。</p>
 * @method void setStatus(string $Status) 设置<p>会话状态过滤条件，如 running / sleeping / suspended。</p>
 * @method string getCommand() 获取<p>命令类型过滤条件，支持 &quot;Not Sleep&quot; 表示非睡眠连接。</p>
 * @method void setCommand(string $Command) 设置<p>命令类型过滤条件，支持 &quot;Not Sleep&quot; 表示非睡眠连接。</p>
 * @method string getSqlText() 获取<p>SQL 文本模糊过滤条件。</p>
 * @method void setSqlText(string $SqlText) 设置<p>SQL 文本模糊过滤条件。</p>
 * @method integer getTime() 获取<p>执行时长阈值（秒）过滤条件，仅返回执行时长不小于该值的会话。</p>
 * @method void setTime(integer $Time) 设置<p>执行时长阈值（秒）过滤条件，仅返回执行时长不小于该值的会话。</p>
 */
class DescribeProcessListSqlServerParams extends AbstractModel
{
    /**
     * @var integer <p>会话ID过滤条件。</p>
     */
    public $SessionId;

    /**
     * @var string <p>主机名过滤条件，模糊匹配。</p>
     */
    public $HostName;

    /**
     * @var string <p>登录名过滤条件。</p>
     */
    public $LoginName;

    /**
     * @var string <p>数据库名过滤条件。</p>
     */
    public $DbName;

    /**
     * @var string <p>会话状态过滤条件，如 running / sleeping / suspended。</p>
     */
    public $Status;

    /**
     * @var string <p>命令类型过滤条件，支持 &quot;Not Sleep&quot; 表示非睡眠连接。</p>
     */
    public $Command;

    /**
     * @var string <p>SQL 文本模糊过滤条件。</p>
     */
    public $SqlText;

    /**
     * @var integer <p>执行时长阈值（秒）过滤条件，仅返回执行时长不小于该值的会话。</p>
     */
    public $Time;

    /**
     * @param integer $SessionId <p>会话ID过滤条件。</p>
     * @param string $HostName <p>主机名过滤条件，模糊匹配。</p>
     * @param string $LoginName <p>登录名过滤条件。</p>
     * @param string $DbName <p>数据库名过滤条件。</p>
     * @param string $Status <p>会话状态过滤条件，如 running / sleeping / suspended。</p>
     * @param string $Command <p>命令类型过滤条件，支持 &quot;Not Sleep&quot; 表示非睡眠连接。</p>
     * @param string $SqlText <p>SQL 文本模糊过滤条件。</p>
     * @param integer $Time <p>执行时长阈值（秒）过滤条件，仅返回执行时长不小于该值的会话。</p>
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
        if (array_key_exists("SessionId",$param) and $param["SessionId"] !== null) {
            $this->SessionId = $param["SessionId"];
        }

        if (array_key_exists("HostName",$param) and $param["HostName"] !== null) {
            $this->HostName = $param["HostName"];
        }

        if (array_key_exists("LoginName",$param) and $param["LoginName"] !== null) {
            $this->LoginName = $param["LoginName"];
        }

        if (array_key_exists("DbName",$param) and $param["DbName"] !== null) {
            $this->DbName = $param["DbName"];
        }

        if (array_key_exists("Status",$param) and $param["Status"] !== null) {
            $this->Status = $param["Status"];
        }

        if (array_key_exists("Command",$param) and $param["Command"] !== null) {
            $this->Command = $param["Command"];
        }

        if (array_key_exists("SqlText",$param) and $param["SqlText"] !== null) {
            $this->SqlText = $param["SqlText"];
        }

        if (array_key_exists("Time",$param) and $param["Time"] !== null) {
            $this->Time = $param["Time"];
        }
    }
}
