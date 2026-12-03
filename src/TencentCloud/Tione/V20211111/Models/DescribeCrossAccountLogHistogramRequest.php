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
namespace TencentCloud\Tione\V20211111\Models;
use TencentCloud\Common\AbstractModel;

/**
 * DescribeCrossAccountLogHistogram请求参数结构体
 *
 * @method UserLogConfig getConfig() 获取跨账号 CLS 拉取公共配置
 * @method void setConfig(UserLogConfig $Config) 设置跨账号 CLS 拉取公共配置
 * @method integer getFrom() 获取要查询的日志的起始时间，Unix 时间戳，单位 ms
 * @method void setFrom(integer $From) 设置要查询的日志的起始时间，Unix 时间戳，单位 ms
 * @method integer getTo() 获取要查询的日志的结束时间，Unix 时间戳，单位 ms
 * @method void setTo(integer $To) 设置要查询的日志的结束时间，Unix 时间戳，单位 ms
 * @method string getQuery() 获取检索分析语句
 * @method void setQuery(string $Query) 设置检索分析语句
 * @method string getTopicId() 获取要查询的日志主题 ID
 * @method void setTopicId(string $TopicId) 设置要查询的日志主题 ID
 * @method integer getInterval() 获取时间间隔，单位 ms，限制 (To-From)/Interval <= 200
 * @method void setInterval(integer $Interval) 设置时间间隔，单位 ms，限制 (To-From)/Interval <= 200
 * @method integer getSyntaxRule() 获取检索语法规则，0:Lucene，1:CQL（默认 0）
 * @method void setSyntaxRule(integer $SyntaxRule) 设置检索语法规则，0:Lucene，1:CQL（默认 0）
 */
class DescribeCrossAccountLogHistogramRequest extends AbstractModel
{
    /**
     * @var UserLogConfig 跨账号 CLS 拉取公共配置
     */
    public $Config;

    /**
     * @var integer 要查询的日志的起始时间，Unix 时间戳，单位 ms
     */
    public $From;

    /**
     * @var integer 要查询的日志的结束时间，Unix 时间戳，单位 ms
     */
    public $To;

    /**
     * @var string 检索分析语句
     */
    public $Query;

    /**
     * @var string 要查询的日志主题 ID
     */
    public $TopicId;

    /**
     * @var integer 时间间隔，单位 ms，限制 (To-From)/Interval <= 200
     */
    public $Interval;

    /**
     * @var integer 检索语法规则，0:Lucene，1:CQL（默认 0）
     */
    public $SyntaxRule;

    /**
     * @param UserLogConfig $Config 跨账号 CLS 拉取公共配置
     * @param integer $From 要查询的日志的起始时间，Unix 时间戳，单位 ms
     * @param integer $To 要查询的日志的结束时间，Unix 时间戳，单位 ms
     * @param string $Query 检索分析语句
     * @param string $TopicId 要查询的日志主题 ID
     * @param integer $Interval 时间间隔，单位 ms，限制 (To-From)/Interval <= 200
     * @param integer $SyntaxRule 检索语法规则，0:Lucene，1:CQL（默认 0）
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
        if (array_key_exists("Config",$param) and $param["Config"] !== null) {
            $this->Config = new UserLogConfig();
            $this->Config->deserialize($param["Config"]);
        }

        if (array_key_exists("From",$param) and $param["From"] !== null) {
            $this->From = $param["From"];
        }

        if (array_key_exists("To",$param) and $param["To"] !== null) {
            $this->To = $param["To"];
        }

        if (array_key_exists("Query",$param) and $param["Query"] !== null) {
            $this->Query = $param["Query"];
        }

        if (array_key_exists("TopicId",$param) and $param["TopicId"] !== null) {
            $this->TopicId = $param["TopicId"];
        }

        if (array_key_exists("Interval",$param) and $param["Interval"] !== null) {
            $this->Interval = $param["Interval"];
        }

        if (array_key_exists("SyntaxRule",$param) and $param["SyntaxRule"] !== null) {
            $this->SyntaxRule = $param["SyntaxRule"];
        }
    }
}
