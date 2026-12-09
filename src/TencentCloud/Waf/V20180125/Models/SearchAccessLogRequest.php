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
 * SearchAccessLog请求参数结构体
 *
 * @method string getTopicId() 获取<p>客户要查询的日志主题ID，每个客户都有对应的一个主题，新版本此字段填空字符串</p><p>可通过查询日志主题列表接口 DescribeTopics 获取或在控制台查看</p>
 * @method void setTopicId(string $TopicId) 设置<p>客户要查询的日志主题ID，每个客户都有对应的一个主题，新版本此字段填空字符串</p><p>可通过查询日志主题列表接口 DescribeTopics 获取或在控制台查看</p>
 * @method integer getFrom() 获取<p>要查询的日志的起始时间，Unix时间戳，单位ms</p>
 * @method void setFrom(integer $From) 设置<p>要查询的日志的起始时间，Unix时间戳，单位ms</p>
 * @method integer getTo() 获取<p>要查询的日志的结束时间，Unix时间戳，单位ms</p>
 * @method void setTo(integer $To) 设置<p>要查询的日志的结束时间，Unix时间戳，单位ms</p>
 * @method string getQuery() 获取<p>查询语句，语句长度最大为4096</p>
 * @method void setQuery(string $Query) 设置<p>查询语句，语句长度最大为4096</p>
 * @method integer getLimit() 获取<p>单次查询返回的日志条数，最大值为100</p>
 * @method void setLimit(integer $Limit) 设置<p>单次查询返回的日志条数，最大值为100</p>
 * @method string getContext() 获取<p>新版本此字段失效，填空字符串，翻页使用Page</p>
 * @method void setContext(string $Context) 设置<p>新版本此字段失效，填空字符串，翻页使用Page</p>
 * @method string getSort() 获取<p>日志接口是否按时间排序返回；可选值：asc(升序)、desc(降序)，默认为 desc</p>
 * @method void setSort(string $Sort) 设置<p>日志接口是否按时间排序返回；可选值：asc(升序)、desc(降序)，默认为 desc</p>
 * @method integer getPage() 获取<p>第几页，从0开始。新版本接口字段</p>
 * @method void setPage(integer $Page) 设置<p>第几页，从0开始。新版本接口字段</p>
 */
class SearchAccessLogRequest extends AbstractModel
{
    /**
     * @var string <p>客户要查询的日志主题ID，每个客户都有对应的一个主题，新版本此字段填空字符串</p><p>可通过查询日志主题列表接口 DescribeTopics 获取或在控制台查看</p>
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
     * @var integer <p>单次查询返回的日志条数，最大值为100</p>
     */
    public $Limit;

    /**
     * @var string <p>新版本此字段失效，填空字符串，翻页使用Page</p>
     */
    public $Context;

    /**
     * @var string <p>日志接口是否按时间排序返回；可选值：asc(升序)、desc(降序)，默认为 desc</p>
     */
    public $Sort;

    /**
     * @var integer <p>第几页，从0开始。新版本接口字段</p>
     */
    public $Page;

    /**
     * @param string $TopicId <p>客户要查询的日志主题ID，每个客户都有对应的一个主题，新版本此字段填空字符串</p><p>可通过查询日志主题列表接口 DescribeTopics 获取或在控制台查看</p>
     * @param integer $From <p>要查询的日志的起始时间，Unix时间戳，单位ms</p>
     * @param integer $To <p>要查询的日志的结束时间，Unix时间戳，单位ms</p>
     * @param string $Query <p>查询语句，语句长度最大为4096</p>
     * @param integer $Limit <p>单次查询返回的日志条数，最大值为100</p>
     * @param string $Context <p>新版本此字段失效，填空字符串，翻页使用Page</p>
     * @param string $Sort <p>日志接口是否按时间排序返回；可选值：asc(升序)、desc(降序)，默认为 desc</p>
     * @param integer $Page <p>第几页，从0开始。新版本接口字段</p>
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

        if (array_key_exists("Limit",$param) and $param["Limit"] !== null) {
            $this->Limit = $param["Limit"];
        }

        if (array_key_exists("Context",$param) and $param["Context"] !== null) {
            $this->Context = $param["Context"];
        }

        if (array_key_exists("Sort",$param) and $param["Sort"] !== null) {
            $this->Sort = $param["Sort"];
        }

        if (array_key_exists("Page",$param) and $param["Page"] !== null) {
            $this->Page = $param["Page"];
        }
    }
}
