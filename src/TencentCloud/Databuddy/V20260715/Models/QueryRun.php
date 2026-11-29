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
namespace TencentCloud\Databuddy\V20260715\Models;
use TencentCloud\Common\AbstractModel;

/**
 * SQL脚本运行记录
 *
 * @method string getEndTime() 获取<p>结束时间戳(毫秒)</p>
 * @method void setEndTime(string $EndTime) 设置<p>结束时间戳(毫秒)</p>
 * @method string getErrorMessage() 获取<p>运行失败的错误信息</p>
 * @method void setErrorMessage(string $ErrorMessage) 设置<p>运行失败的错误信息</p>
 * @method array getExecutions() 获取<p>子查询执行记录</p>
 * @method void setExecutions(array $Executions) 设置<p>子查询执行记录</p>
 * @method string getQueryId() 获取<p>SQL脚本ID</p>
 * @method void setQueryId(string $QueryId) 设置<p>SQL脚本ID</p>
 * @method string getRunId() 获取<p>运行记录ID</p>
 * @method void setRunId(string $RunId) 设置<p>运行记录ID</p>
 * @method string getRunName() 获取<p>运行记录名称</p>
 * @method void setRunName(string $RunName) 设置<p>运行记录名称</p>
 * @method string getStartTime() 获取<p>开始时间戳(毫秒)</p>
 * @method void setStartTime(string $StartTime) 设置<p>开始时间戳(毫秒)</p>
 * @method string getStatus() 获取<p>运行状态</p><p>枚举值：</p><ul><li>FAILED： 运行失败</li><li>RUNNING： 运行中</li></ul>
 * @method void setStatus(string $Status) 设置<p>运行状态</p><p>枚举值：</p><ul><li>FAILED： 运行失败</li><li>RUNNING： 运行中</li></ul>
 * @method string getTimeCost() 获取<p>执行耗时(毫秒)</p>
 * @method void setTimeCost(string $TimeCost) 设置<p>执行耗时(毫秒)</p>
 * @method string getSqlSyntax() 获取<p>SQL语法标记快照：SPARK_SQL-Spark SQL语法(默认)，DORIS_SQL-Doris SQL语法</p><p>枚举值：</p><ul><li>SPARK_SQL： Spark SQL语法</li><li>DORIS_SQL： Doris SQL语法</li></ul>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setSqlSyntax(string $SqlSyntax) 设置<p>SQL语法标记快照：SPARK_SQL-Spark SQL语法(默认)，DORIS_SQL-Doris SQL语法</p><p>枚举值：</p><ul><li>SPARK_SQL： Spark SQL语法</li><li>DORIS_SQL： Doris SQL语法</li></ul>
注意：此字段可能返回 null，表示取不到有效值。
 */
class QueryRun extends AbstractModel
{
    /**
     * @var string <p>结束时间戳(毫秒)</p>
     */
    public $EndTime;

    /**
     * @var string <p>运行失败的错误信息</p>
     */
    public $ErrorMessage;

    /**
     * @var array <p>子查询执行记录</p>
     */
    public $Executions;

    /**
     * @var string <p>SQL脚本ID</p>
     */
    public $QueryId;

    /**
     * @var string <p>运行记录ID</p>
     */
    public $RunId;

    /**
     * @var string <p>运行记录名称</p>
     */
    public $RunName;

    /**
     * @var string <p>开始时间戳(毫秒)</p>
     */
    public $StartTime;

    /**
     * @var string <p>运行状态</p><p>枚举值：</p><ul><li>FAILED： 运行失败</li><li>RUNNING： 运行中</li></ul>
     */
    public $Status;

    /**
     * @var string <p>执行耗时(毫秒)</p>
     */
    public $TimeCost;

    /**
     * @var string <p>SQL语法标记快照：SPARK_SQL-Spark SQL语法(默认)，DORIS_SQL-Doris SQL语法</p><p>枚举值：</p><ul><li>SPARK_SQL： Spark SQL语法</li><li>DORIS_SQL： Doris SQL语法</li></ul>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $SqlSyntax;

    /**
     * @param string $EndTime <p>结束时间戳(毫秒)</p>
     * @param string $ErrorMessage <p>运行失败的错误信息</p>
     * @param array $Executions <p>子查询执行记录</p>
     * @param string $QueryId <p>SQL脚本ID</p>
     * @param string $RunId <p>运行记录ID</p>
     * @param string $RunName <p>运行记录名称</p>
     * @param string $StartTime <p>开始时间戳(毫秒)</p>
     * @param string $Status <p>运行状态</p><p>枚举值：</p><ul><li>FAILED： 运行失败</li><li>RUNNING： 运行中</li></ul>
     * @param string $TimeCost <p>执行耗时(毫秒)</p>
     * @param string $SqlSyntax <p>SQL语法标记快照：SPARK_SQL-Spark SQL语法(默认)，DORIS_SQL-Doris SQL语法</p><p>枚举值：</p><ul><li>SPARK_SQL： Spark SQL语法</li><li>DORIS_SQL： Doris SQL语法</li></ul>
注意：此字段可能返回 null，表示取不到有效值。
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
        if (array_key_exists("EndTime",$param) and $param["EndTime"] !== null) {
            $this->EndTime = $param["EndTime"];
        }

        if (array_key_exists("ErrorMessage",$param) and $param["ErrorMessage"] !== null) {
            $this->ErrorMessage = $param["ErrorMessage"];
        }

        if (array_key_exists("Executions",$param) and $param["Executions"] !== null) {
            $this->Executions = [];
            foreach ($param["Executions"] as $key => $value){
                $obj = new QueryRunExecution();
                $obj->deserialize($value);
                array_push($this->Executions, $obj);
            }
        }

        if (array_key_exists("QueryId",$param) and $param["QueryId"] !== null) {
            $this->QueryId = $param["QueryId"];
        }

        if (array_key_exists("RunId",$param) and $param["RunId"] !== null) {
            $this->RunId = $param["RunId"];
        }

        if (array_key_exists("RunName",$param) and $param["RunName"] !== null) {
            $this->RunName = $param["RunName"];
        }

        if (array_key_exists("StartTime",$param) and $param["StartTime"] !== null) {
            $this->StartTime = $param["StartTime"];
        }

        if (array_key_exists("Status",$param) and $param["Status"] !== null) {
            $this->Status = $param["Status"];
        }

        if (array_key_exists("TimeCost",$param) and $param["TimeCost"] !== null) {
            $this->TimeCost = $param["TimeCost"];
        }

        if (array_key_exists("SqlSyntax",$param) and $param["SqlSyntax"] !== null) {
            $this->SqlSyntax = $param["SqlSyntax"];
        }
    }
}
