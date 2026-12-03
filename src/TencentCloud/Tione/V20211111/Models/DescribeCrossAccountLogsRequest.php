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
 * DescribeCrossAccountLogs请求参数结构体
 *
 * @method UserLogConfig getConfig() 获取跨账号 CLS 拉取公共配置
 * @method void setConfig(UserLogConfig $Config) 设置跨账号 CLS 拉取公共配置
 * @method integer getFrom() 获取要检索分析的日志的起始时间，Unix 时间戳（毫秒）
 * @method void setFrom(integer $From) 设置要检索分析的日志的起始时间，Unix 时间戳（毫秒）
 * @method integer getTo() 获取要检索分析的日志的结束时间，Unix 时间戳（毫秒）
 * @method void setTo(integer $To) 设置要检索分析的日志的结束时间，Unix 时间戳（毫秒）
 * @method string getQueryString() 获取检索分析语句，最大长度 12KB
 * @method void setQueryString(string $QueryString) 设置检索分析语句，最大长度 12KB
 * @method integer getQuerySyntax() 获取检索语法规则，0:Lucene，1:CQL（默认 1）
 * @method void setQuerySyntax(integer $QuerySyntax) 设置检索语法规则，0:Lucene，1:CQL（默认 1）
 * @method string getTopicId() 获取单个日志主题 ID（与 Topics 二选一）
 * @method void setTopicId(string $TopicId) 设置单个日志主题 ID（与 Topics 二选一）
 * @method array getTopics() 获取多日志主题列表（与 TopicId 二选一），最大 50 个
 * @method void setTopics(array $Topics) 设置多日志主题列表（与 TopicId 二选一），最大 50 个
 * @method string getSort() 获取原始日志按时间排序返回，asc/desc，默认 desc
 * @method void setSort(string $Sort) 设置原始日志按时间排序返回，asc/desc，默认 desc
 * @method integer getLimit() 获取单次查询返回的原始日志条数，默认 100，最大 1000
 * @method void setLimit(integer $Limit) 设置单次查询返回的原始日志条数，默认 100，最大 1000
 * @method integer getOffset() 获取查询原始日志的偏移量，默认 0
 * @method void setOffset(integer $Offset) 设置查询原始日志的偏移量，默认 0
 * @method string getContext() 获取透传上次接口返回的 Context 值
 * @method void setContext(string $Context) 设置透传上次接口返回的 Context 值
 * @method float getSamplingRate() 获取统计分析采样率，默认 1（不采样）
 * @method void setSamplingRate(float $SamplingRate) 设置统计分析采样率，默认 1（不采样）
 * @method boolean getUseNewAnalysis() 获取true 使用新的检索结果返回方式（AnalysisRecords/Columns）
 * @method void setUseNewAnalysis(boolean $UseNewAnalysis) 设置true 使用新的检索结果返回方式（AnalysisRecords/Columns）
 * @method boolean getHighLight() 获取是否高亮符合检索条件的关键词
 * @method void setHighLight(boolean $HighLight) 设置是否高亮符合检索条件的关键词
 */
class DescribeCrossAccountLogsRequest extends AbstractModel
{
    /**
     * @var UserLogConfig 跨账号 CLS 拉取公共配置
     */
    public $Config;

    /**
     * @var integer 要检索分析的日志的起始时间，Unix 时间戳（毫秒）
     */
    public $From;

    /**
     * @var integer 要检索分析的日志的结束时间，Unix 时间戳（毫秒）
     */
    public $To;

    /**
     * @var string 检索分析语句，最大长度 12KB
     */
    public $QueryString;

    /**
     * @var integer 检索语法规则，0:Lucene，1:CQL（默认 1）
     */
    public $QuerySyntax;

    /**
     * @var string 单个日志主题 ID（与 Topics 二选一）
     */
    public $TopicId;

    /**
     * @var array 多日志主题列表（与 TopicId 二选一），最大 50 个
     */
    public $Topics;

    /**
     * @var string 原始日志按时间排序返回，asc/desc，默认 desc
     */
    public $Sort;

    /**
     * @var integer 单次查询返回的原始日志条数，默认 100，最大 1000
     */
    public $Limit;

    /**
     * @var integer 查询原始日志的偏移量，默认 0
     */
    public $Offset;

    /**
     * @var string 透传上次接口返回的 Context 值
     */
    public $Context;

    /**
     * @var float 统计分析采样率，默认 1（不采样）
     */
    public $SamplingRate;

    /**
     * @var boolean true 使用新的检索结果返回方式（AnalysisRecords/Columns）
     */
    public $UseNewAnalysis;

    /**
     * @var boolean 是否高亮符合检索条件的关键词
     */
    public $HighLight;

    /**
     * @param UserLogConfig $Config 跨账号 CLS 拉取公共配置
     * @param integer $From 要检索分析的日志的起始时间，Unix 时间戳（毫秒）
     * @param integer $To 要检索分析的日志的结束时间，Unix 时间戳（毫秒）
     * @param string $QueryString 检索分析语句，最大长度 12KB
     * @param integer $QuerySyntax 检索语法规则，0:Lucene，1:CQL（默认 1）
     * @param string $TopicId 单个日志主题 ID（与 Topics 二选一）
     * @param array $Topics 多日志主题列表（与 TopicId 二选一），最大 50 个
     * @param string $Sort 原始日志按时间排序返回，asc/desc，默认 desc
     * @param integer $Limit 单次查询返回的原始日志条数，默认 100，最大 1000
     * @param integer $Offset 查询原始日志的偏移量，默认 0
     * @param string $Context 透传上次接口返回的 Context 值
     * @param float $SamplingRate 统计分析采样率，默认 1（不采样）
     * @param boolean $UseNewAnalysis true 使用新的检索结果返回方式（AnalysisRecords/Columns）
     * @param boolean $HighLight 是否高亮符合检索条件的关键词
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

        if (array_key_exists("QueryString",$param) and $param["QueryString"] !== null) {
            $this->QueryString = $param["QueryString"];
        }

        if (array_key_exists("QuerySyntax",$param) and $param["QuerySyntax"] !== null) {
            $this->QuerySyntax = $param["QuerySyntax"];
        }

        if (array_key_exists("TopicId",$param) and $param["TopicId"] !== null) {
            $this->TopicId = $param["TopicId"];
        }

        if (array_key_exists("Topics",$param) and $param["Topics"] !== null) {
            $this->Topics = [];
            foreach ($param["Topics"] as $key => $value){
                $obj = new ClsMultiTopicSearchInformation();
                $obj->deserialize($value);
                array_push($this->Topics, $obj);
            }
        }

        if (array_key_exists("Sort",$param) and $param["Sort"] !== null) {
            $this->Sort = $param["Sort"];
        }

        if (array_key_exists("Limit",$param) and $param["Limit"] !== null) {
            $this->Limit = $param["Limit"];
        }

        if (array_key_exists("Offset",$param) and $param["Offset"] !== null) {
            $this->Offset = $param["Offset"];
        }

        if (array_key_exists("Context",$param) and $param["Context"] !== null) {
            $this->Context = $param["Context"];
        }

        if (array_key_exists("SamplingRate",$param) and $param["SamplingRate"] !== null) {
            $this->SamplingRate = $param["SamplingRate"];
        }

        if (array_key_exists("UseNewAnalysis",$param) and $param["UseNewAnalysis"] !== null) {
            $this->UseNewAnalysis = $param["UseNewAnalysis"];
        }

        if (array_key_exists("HighLight",$param) and $param["HighLight"] !== null) {
            $this->HighLight = $param["HighLight"];
        }
    }
}
