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
 * 慢日志详细信息
 *
 * @method string getTimestamp() 获取<p>慢日志记录时间，当product=mysql时，如果数据库版本&lt;=8.0.14 记录的是慢sql完成时间，否则记录的是开始执行时间，格式: &quot;yyyy-MM-dd HH:mm:ss&quot;</p>
 * @method void setTimestamp(string $Timestamp) 设置<p>慢日志记录时间，当product=mysql时，如果数据库版本&lt;=8.0.14 记录的是慢sql完成时间，否则记录的是开始执行时间，格式: &quot;yyyy-MM-dd HH:mm:ss&quot;</p>
 * @method string getSqlText() 获取<p>sql语句</p>
 * @method void setSqlText(string $SqlText) 设置<p>sql语句</p>
 * @method string getDatabase() 获取<p>数据库</p>
 * @method void setDatabase(string $Database) 设置<p>数据库</p>
 * @method string getUserName() 获取<p>User来源</p>
 * @method void setUserName(string $UserName) 设置<p>User来源</p>
 * @method string getUserHost() 获取<p>IP来源</p>
 * @method void setUserHost(string $UserHost) 设置<p>IP来源</p>
 * @method float getQueryTime() 获取<p>执行时间,单位秒</p>
 * @method void setQueryTime(float $QueryTime) 设置<p>执行时间,单位秒</p>
 * @method float getLockTime() 获取<p>锁时间,单位秒</p>
 * @method void setLockTime(float $LockTime) 设置<p>锁时间,单位秒</p>
 * @method integer getRowsExamined() 获取<p>扫描行数</p>
 * @method void setRowsExamined(integer $RowsExamined) 设置<p>扫描行数</p>
 * @method integer getRowsSent() 获取<p>返回行数</p>
 * @method void setRowsSent(integer $RowsSent) 设置<p>返回行数</p>
 * @method string getInstanceId() 获取
 * @method void setInstanceId(string $InstanceId) 设置
 * @method string getClientAppName() 获取
 * @method void setClientAppName(string $ClientAppName) 设置
 * @method string getClientHostName() 获取
 * @method void setClientHostName(string $ClientHostName) 设置
 */
class SlowLogInfoItem extends AbstractModel
{
    /**
     * @var string <p>慢日志记录时间，当product=mysql时，如果数据库版本&lt;=8.0.14 记录的是慢sql完成时间，否则记录的是开始执行时间，格式: &quot;yyyy-MM-dd HH:mm:ss&quot;</p>
     */
    public $Timestamp;

    /**
     * @var string <p>sql语句</p>
     */
    public $SqlText;

    /**
     * @var string <p>数据库</p>
     */
    public $Database;

    /**
     * @var string <p>User来源</p>
     */
    public $UserName;

    /**
     * @var string <p>IP来源</p>
     */
    public $UserHost;

    /**
     * @var float <p>执行时间,单位秒</p>
     */
    public $QueryTime;

    /**
     * @var float <p>锁时间,单位秒</p>
     */
    public $LockTime;

    /**
     * @var integer <p>扫描行数</p>
     */
    public $RowsExamined;

    /**
     * @var integer <p>返回行数</p>
     */
    public $RowsSent;

    /**
     * @var string 
     */
    public $InstanceId;

    /**
     * @var string 
     */
    public $ClientAppName;

    /**
     * @var string 
     */
    public $ClientHostName;

    /**
     * @param string $Timestamp <p>慢日志记录时间，当product=mysql时，如果数据库版本&lt;=8.0.14 记录的是慢sql完成时间，否则记录的是开始执行时间，格式: &quot;yyyy-MM-dd HH:mm:ss&quot;</p>
     * @param string $SqlText <p>sql语句</p>
     * @param string $Database <p>数据库</p>
     * @param string $UserName <p>User来源</p>
     * @param string $UserHost <p>IP来源</p>
     * @param float $QueryTime <p>执行时间,单位秒</p>
     * @param float $LockTime <p>锁时间,单位秒</p>
     * @param integer $RowsExamined <p>扫描行数</p>
     * @param integer $RowsSent <p>返回行数</p>
     * @param string $InstanceId 
     * @param string $ClientAppName 
     * @param string $ClientHostName 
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
        if (array_key_exists("Timestamp",$param) and $param["Timestamp"] !== null) {
            $this->Timestamp = $param["Timestamp"];
        }

        if (array_key_exists("SqlText",$param) and $param["SqlText"] !== null) {
            $this->SqlText = $param["SqlText"];
        }

        if (array_key_exists("Database",$param) and $param["Database"] !== null) {
            $this->Database = $param["Database"];
        }

        if (array_key_exists("UserName",$param) and $param["UserName"] !== null) {
            $this->UserName = $param["UserName"];
        }

        if (array_key_exists("UserHost",$param) and $param["UserHost"] !== null) {
            $this->UserHost = $param["UserHost"];
        }

        if (array_key_exists("QueryTime",$param) and $param["QueryTime"] !== null) {
            $this->QueryTime = $param["QueryTime"];
        }

        if (array_key_exists("LockTime",$param) and $param["LockTime"] !== null) {
            $this->LockTime = $param["LockTime"];
        }

        if (array_key_exists("RowsExamined",$param) and $param["RowsExamined"] !== null) {
            $this->RowsExamined = $param["RowsExamined"];
        }

        if (array_key_exists("RowsSent",$param) and $param["RowsSent"] !== null) {
            $this->RowsSent = $param["RowsSent"];
        }

        if (array_key_exists("InstanceId",$param) and $param["InstanceId"] !== null) {
            $this->InstanceId = $param["InstanceId"];
        }

        if (array_key_exists("ClientAppName",$param) and $param["ClientAppName"] !== null) {
            $this->ClientAppName = $param["ClientAppName"];
        }

        if (array_key_exists("ClientHostName",$param) and $param["ClientHostName"] !== null) {
            $this->ClientHostName = $param["ClientHostName"];
        }
    }
}
