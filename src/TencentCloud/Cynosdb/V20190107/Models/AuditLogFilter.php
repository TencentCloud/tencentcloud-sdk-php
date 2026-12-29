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
namespace TencentCloud\Cynosdb\V20190107\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 审计日志过滤条件。查询审计日志时，用户过滤返回的审计日志。
 *
 * @method array getHost() 获取<p>客户端地址。</p>
 * @method void setHost(array $Host) 设置<p>客户端地址。</p>
 * @method array getUser() 获取<p>用户名。</p>
 * @method void setUser(array $User) 设置<p>用户名。</p>
 * @method array getDBName() 获取<p>数据库名称。</p>
 * @method void setDBName(array $DBName) 设置<p>数据库名称。</p>
 * @method array getTableName() 获取<p>表名称。</p>
 * @method void setTableName(array $TableName) 设置<p>表名称。</p>
 * @method array getPolicyName() 获取<p>审计策略名称。</p>
 * @method void setPolicyName(array $PolicyName) 设置<p>审计策略名称。</p>
 * @method string getSql() 获取<p>SQL 语句。支持模糊匹配。</p>
 * @method void setSql(string $Sql) 设置<p>SQL 语句。支持模糊匹配。</p>
 * @method string getSqlType() 获取<p>SQL 类型。目前支持：&quot;SELECT&quot;, &quot;INSERT&quot;, &quot;UPDATE&quot;, &quot;DELETE&quot;, &quot;CREATE&quot;, &quot;DROP&quot;, &quot;ALTER&quot;, &quot;SET&quot;, &quot;REPLACE&quot;, &quot;EXECUTE&quot;。</p>
 * @method void setSqlType(string $SqlType) 设置<p>SQL 类型。目前支持：&quot;SELECT&quot;, &quot;INSERT&quot;, &quot;UPDATE&quot;, &quot;DELETE&quot;, &quot;CREATE&quot;, &quot;DROP&quot;, &quot;ALTER&quot;, &quot;SET&quot;, &quot;REPLACE&quot;, &quot;EXECUTE&quot;。</p>
 * @method integer getExecTime() 获取<p>执行时间。单位为：ms。表示筛选执行时间大于该值的审计日志。</p>
 * @method void setExecTime(integer $ExecTime) 设置<p>执行时间。单位为：ms。表示筛选执行时间大于该值的审计日志。</p>
 * @method integer getAffectRows() 获取<p>影响行数。表示筛选影响行数大于该值的审计日志。</p>
 * @method void setAffectRows(integer $AffectRows) 设置<p>影响行数。表示筛选影响行数大于该值的审计日志。</p>
 * @method array getSqlTypes() 获取<p>SQL 类型。支持多个类型同时查询。目前支持：&quot;SELECT&quot;, &quot;INSERT&quot;, &quot;UPDATE&quot;, &quot;DELETE&quot;, &quot;CREATE&quot;, &quot;DROP&quot;, &quot;ALTER&quot;, &quot;SET&quot;, &quot;REPLACE&quot;, &quot;EXECUTE&quot;。</p>
 * @method void setSqlTypes(array $SqlTypes) 设置<p>SQL 类型。支持多个类型同时查询。目前支持：&quot;SELECT&quot;, &quot;INSERT&quot;, &quot;UPDATE&quot;, &quot;DELETE&quot;, &quot;CREATE&quot;, &quot;DROP&quot;, &quot;ALTER&quot;, &quot;SET&quot;, &quot;REPLACE&quot;, &quot;EXECUTE&quot;。</p>
 * @method array getSqls() 获取<p>SQL 语句。支持传递多个sql语句。</p>
 * @method void setSqls(array $Sqls) 设置<p>SQL 语句。支持传递多个sql语句。</p>
 * @method integer getSentRows() 获取<p>返回行数。</p>
 * @method void setSentRows(integer $SentRows) 设置<p>返回行数。</p>
 * @method array getThreadId() 获取<p>线程ID。</p>
 * @method void setThreadId(array $ThreadId) 设置<p>线程ID。</p>
 */
class AuditLogFilter extends AbstractModel
{
    /**
     * @var array <p>客户端地址。</p>
     */
    public $Host;

    /**
     * @var array <p>用户名。</p>
     */
    public $User;

    /**
     * @var array <p>数据库名称。</p>
     */
    public $DBName;

    /**
     * @var array <p>表名称。</p>
     */
    public $TableName;

    /**
     * @var array <p>审计策略名称。</p>
     */
    public $PolicyName;

    /**
     * @var string <p>SQL 语句。支持模糊匹配。</p>
     */
    public $Sql;

    /**
     * @var string <p>SQL 类型。目前支持：&quot;SELECT&quot;, &quot;INSERT&quot;, &quot;UPDATE&quot;, &quot;DELETE&quot;, &quot;CREATE&quot;, &quot;DROP&quot;, &quot;ALTER&quot;, &quot;SET&quot;, &quot;REPLACE&quot;, &quot;EXECUTE&quot;。</p>
     */
    public $SqlType;

    /**
     * @var integer <p>执行时间。单位为：ms。表示筛选执行时间大于该值的审计日志。</p>
     */
    public $ExecTime;

    /**
     * @var integer <p>影响行数。表示筛选影响行数大于该值的审计日志。</p>
     */
    public $AffectRows;

    /**
     * @var array <p>SQL 类型。支持多个类型同时查询。目前支持：&quot;SELECT&quot;, &quot;INSERT&quot;, &quot;UPDATE&quot;, &quot;DELETE&quot;, &quot;CREATE&quot;, &quot;DROP&quot;, &quot;ALTER&quot;, &quot;SET&quot;, &quot;REPLACE&quot;, &quot;EXECUTE&quot;。</p>
     */
    public $SqlTypes;

    /**
     * @var array <p>SQL 语句。支持传递多个sql语句。</p>
     */
    public $Sqls;

    /**
     * @var integer <p>返回行数。</p>
     */
    public $SentRows;

    /**
     * @var array <p>线程ID。</p>
     */
    public $ThreadId;

    /**
     * @param array $Host <p>客户端地址。</p>
     * @param array $User <p>用户名。</p>
     * @param array $DBName <p>数据库名称。</p>
     * @param array $TableName <p>表名称。</p>
     * @param array $PolicyName <p>审计策略名称。</p>
     * @param string $Sql <p>SQL 语句。支持模糊匹配。</p>
     * @param string $SqlType <p>SQL 类型。目前支持：&quot;SELECT&quot;, &quot;INSERT&quot;, &quot;UPDATE&quot;, &quot;DELETE&quot;, &quot;CREATE&quot;, &quot;DROP&quot;, &quot;ALTER&quot;, &quot;SET&quot;, &quot;REPLACE&quot;, &quot;EXECUTE&quot;。</p>
     * @param integer $ExecTime <p>执行时间。单位为：ms。表示筛选执行时间大于该值的审计日志。</p>
     * @param integer $AffectRows <p>影响行数。表示筛选影响行数大于该值的审计日志。</p>
     * @param array $SqlTypes <p>SQL 类型。支持多个类型同时查询。目前支持：&quot;SELECT&quot;, &quot;INSERT&quot;, &quot;UPDATE&quot;, &quot;DELETE&quot;, &quot;CREATE&quot;, &quot;DROP&quot;, &quot;ALTER&quot;, &quot;SET&quot;, &quot;REPLACE&quot;, &quot;EXECUTE&quot;。</p>
     * @param array $Sqls <p>SQL 语句。支持传递多个sql语句。</p>
     * @param integer $SentRows <p>返回行数。</p>
     * @param array $ThreadId <p>线程ID。</p>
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
        if (array_key_exists("Host",$param) and $param["Host"] !== null) {
            $this->Host = $param["Host"];
        }

        if (array_key_exists("User",$param) and $param["User"] !== null) {
            $this->User = $param["User"];
        }

        if (array_key_exists("DBName",$param) and $param["DBName"] !== null) {
            $this->DBName = $param["DBName"];
        }

        if (array_key_exists("TableName",$param) and $param["TableName"] !== null) {
            $this->TableName = $param["TableName"];
        }

        if (array_key_exists("PolicyName",$param) and $param["PolicyName"] !== null) {
            $this->PolicyName = $param["PolicyName"];
        }

        if (array_key_exists("Sql",$param) and $param["Sql"] !== null) {
            $this->Sql = $param["Sql"];
        }

        if (array_key_exists("SqlType",$param) and $param["SqlType"] !== null) {
            $this->SqlType = $param["SqlType"];
        }

        if (array_key_exists("ExecTime",$param) and $param["ExecTime"] !== null) {
            $this->ExecTime = $param["ExecTime"];
        }

        if (array_key_exists("AffectRows",$param) and $param["AffectRows"] !== null) {
            $this->AffectRows = $param["AffectRows"];
        }

        if (array_key_exists("SqlTypes",$param) and $param["SqlTypes"] !== null) {
            $this->SqlTypes = $param["SqlTypes"];
        }

        if (array_key_exists("Sqls",$param) and $param["Sqls"] !== null) {
            $this->Sqls = $param["Sqls"];
        }

        if (array_key_exists("SentRows",$param) and $param["SentRows"] !== null) {
            $this->SentRows = $param["SentRows"];
        }

        if (array_key_exists("ThreadId",$param) and $param["ThreadId"] !== null) {
            $this->ThreadId = $param["ThreadId"];
        }
    }
}
