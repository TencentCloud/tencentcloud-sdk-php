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
namespace TencentCloud\Waf\V20180125\Models;
use TencentCloud\Common\AbstractModel;

/**
 * DescribeAccessHistogram请求参数结构体
 *
 * @method string getTopicId() 获取<p>老版本查询的日志主题ID，新版本传空字符串即可</p><p>可通过查询日志主题列表接口 DescribeTopics 获取或在控制台查看</p>
 * @method void setTopicId(string $TopicId) 设置<p>老版本查询的日志主题ID，新版本传空字符串即可</p><p>可通过查询日志主题列表接口 DescribeTopics 获取或在控制台查看</p>
 * @method integer getFrom() 获取<p>要查询的日志的起始时间，Unix时间戳，单位ms</p>
 * @method void setFrom(integer $From) 设置<p>要查询的日志的起始时间，Unix时间戳，单位ms</p>
 * @method integer getTo() 获取<p>要查询的日志的结束时间，Unix时间戳，单位ms</p>
 * @method void setTo(integer $To) 设置<p>要查询的日志的结束时间，Unix时间戳，单位ms</p>
 * @method string getQuery() 获取<p>查询语句，语句长度最大为4096</p>
 * @method void setQuery(string $Query) 设置<p>查询语句，语句长度最大为4096</p>
 * @method integer getInterval() 获取<p>柱状图间隔时间差，单位ms</p>
 * @method void setInterval(integer $Interval) 设置<p>柱状图间隔时间差，单位ms</p>
 */
class DescribeAccessHistogramRequest extends AbstractModel
{
    /**
     * @var string <p>老版本查询的日志主题ID，新版本传空字符串即可</p><p>可通过查询日志主题列表接口 DescribeTopics 获取或在控制台查看</p>
     */
    public $TopicId;

    /**
     * @var integer <p>要查询的日志的起始时间，Unix时间戳，单位ms</p>
     */
    public $From;

    /**
     * @var integer <p>要查询的日志的结束时间，Unix时间戳，单位ms</p>
     */
    public $To;

    /**
     * @var string <p>查询语句，语句长度最大为4096</p>
     */
    public $Query;

    /**
     * @var integer <p>柱状图间隔时间差，单位ms</p>
     */
    public $Interval;

    /**
     * @param string $TopicId <p>老版本查询的日志主题ID，新版本传空字符串即可</p><p>可通过查询日志主题列表接口 DescribeTopics 获取或在控制台查看</p>
     * @param integer $From <p>要查询的日志的起始时间，Unix时间戳，单位ms</p>
     * @param integer $To <p>要查询的日志的结束时间，Unix时间戳，单位ms</p>
     * @param string $Query <p>查询语句，语句长度最大为4096</p>
     * @param integer $Interval <p>柱状图间隔时间差，单位ms</p>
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
        if (array_key_exists("TopicId",$param) and $param["TopicId"] !== null) {
            $this->TopicId = $param["TopicId"];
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

        if (array_key_exists("Interval",$param) and $param["Interval"] !== null) {
            $this->Interval = $param["Interval"];
        }
    }
}
