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
namespace TencentCloud\Oceanus\V20190422\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 作业启动详情
 *
 * @method string getJobId() 获取<p>作业Id</p>
 * @method void setJobId(string $JobId) 设置<p>作业Id</p>
 * @method integer getRunType() 获取<p>运行类型，1：启动，2：恢复</p>
 * @method void setRunType(integer $RunType) 设置<p>运行类型，1：启动，2：恢复</p>
 * @method string getStartMode() 获取<p>兼容旧版 SQL 类型作业启动参数：指定数据源消费起始时间点（建议传值）<br>保证参数为 LATEST、EARLIEST、T+Timestamp （例:T1557394288000）</p>
 * @method void setStartMode(string $StartMode) 设置<p>兼容旧版 SQL 类型作业启动参数：指定数据源消费起始时间点（建议传值）<br>保证参数为 LATEST、EARLIEST、T+Timestamp （例:T1557394288000）</p>
 * @method integer getJobConfigVersion() 获取<p>当前作业的某个版本<br>（不传默认为非草稿的作业版本）</p>
 * @method void setJobConfigVersion(integer $JobConfigVersion) 设置<p>当前作业的某个版本<br>（不传默认为非草稿的作业版本）</p>
 * @method string getSavepointPath() 获取<p>Savepoint路径</p>
 * @method void setSavepointPath(string $SavepointPath) 设置<p>Savepoint路径</p>
 * @method string getSavepointId() 获取<p>Savepoint的Id</p>
 * @method void setSavepointId(string $SavepointId) 设置<p>Savepoint的Id</p>
 * @method boolean getUseOldSystemConnector() 获取<p>使用历史版本系统依赖</p>
 * @method void setUseOldSystemConnector(boolean $UseOldSystemConnector) 设置<p>使用历史版本系统依赖</p>
 * @method integer getCustomTimestamp() 获取<p>自定义时间戳</p>
 * @method void setCustomTimestamp(integer $CustomTimestamp) 设置<p>自定义时间戳</p>
 * @method string getKafkaScanMode() 获取<p>timestamp; latest-offset;  earliest-offset; 任选一种</p>
 * @method void setKafkaScanMode(string $KafkaScanMode) 设置<p>timestamp; latest-offset;  earliest-offset; 任选一种</p>
 * @method array getRuntimeVars() 获取<p>变量</p>
 * @method void setRuntimeVars(array $RuntimeVars) 设置<p>变量</p>
 */
class RunJobDescription extends AbstractModel
{
    /**
     * @var string <p>作业Id</p>
     */
    public $JobId;

    /**
     * @var integer <p>运行类型，1：启动，2：恢复</p>
     */
    public $RunType;

    /**
     * @var string <p>兼容旧版 SQL 类型作业启动参数：指定数据源消费起始时间点（建议传值）<br>保证参数为 LATEST、EARLIEST、T+Timestamp （例:T1557394288000）</p>
     */
    public $StartMode;

    /**
     * @var integer <p>当前作业的某个版本<br>（不传默认为非草稿的作业版本）</p>
     */
    public $JobConfigVersion;

    /**
     * @var string <p>Savepoint路径</p>
     */
    public $SavepointPath;

    /**
     * @var string <p>Savepoint的Id</p>
     */
    public $SavepointId;

    /**
     * @var boolean <p>使用历史版本系统依赖</p>
     */
    public $UseOldSystemConnector;

    /**
     * @var integer <p>自定义时间戳</p>
     */
    public $CustomTimestamp;

    /**
     * @var string <p>timestamp; latest-offset;  earliest-offset; 任选一种</p>
     */
    public $KafkaScanMode;

    /**
     * @var array <p>变量</p>
     */
    public $RuntimeVars;

    /**
     * @param string $JobId <p>作业Id</p>
     * @param integer $RunType <p>运行类型，1：启动，2：恢复</p>
     * @param string $StartMode <p>兼容旧版 SQL 类型作业启动参数：指定数据源消费起始时间点（建议传值）<br>保证参数为 LATEST、EARLIEST、T+Timestamp （例:T1557394288000）</p>
     * @param integer $JobConfigVersion <p>当前作业的某个版本<br>（不传默认为非草稿的作业版本）</p>
     * @param string $SavepointPath <p>Savepoint路径</p>
     * @param string $SavepointId <p>Savepoint的Id</p>
     * @param boolean $UseOldSystemConnector <p>使用历史版本系统依赖</p>
     * @param integer $CustomTimestamp <p>自定义时间戳</p>
     * @param string $KafkaScanMode <p>timestamp; latest-offset;  earliest-offset; 任选一种</p>
     * @param array $RuntimeVars <p>变量</p>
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
        if (array_key_exists("JobId",$param) and $param["JobId"] !== null) {
            $this->JobId = $param["JobId"];
        }

        if (array_key_exists("RunType",$param) and $param["RunType"] !== null) {
            $this->RunType = $param["RunType"];
        }

        if (array_key_exists("StartMode",$param) and $param["StartMode"] !== null) {
            $this->StartMode = $param["StartMode"];
        }

        if (array_key_exists("JobConfigVersion",$param) and $param["JobConfigVersion"] !== null) {
            $this->JobConfigVersion = $param["JobConfigVersion"];
        }

        if (array_key_exists("SavepointPath",$param) and $param["SavepointPath"] !== null) {
            $this->SavepointPath = $param["SavepointPath"];
        }

        if (array_key_exists("SavepointId",$param) and $param["SavepointId"] !== null) {
            $this->SavepointId = $param["SavepointId"];
        }

        if (array_key_exists("UseOldSystemConnector",$param) and $param["UseOldSystemConnector"] !== null) {
            $this->UseOldSystemConnector = $param["UseOldSystemConnector"];
        }

        if (array_key_exists("CustomTimestamp",$param) and $param["CustomTimestamp"] !== null) {
            $this->CustomTimestamp = $param["CustomTimestamp"];
        }

        if (array_key_exists("KafkaScanMode",$param) and $param["KafkaScanMode"] !== null) {
            $this->KafkaScanMode = $param["KafkaScanMode"];
        }

        if (array_key_exists("RuntimeVars",$param) and $param["RuntimeVars"] !== null) {
            $this->RuntimeVars = [];
            foreach ($param["RuntimeVars"] as $key => $value){
                $obj = new RuntimeVar();
                $obj->deserialize($value);
                array_push($this->RuntimeVars, $obj);
            }
        }
    }
}
