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
 * CLS 日志数据拉取配置
 *
 * @method string getPullMode() 获取<p>拉取方式</p>
 * @method void setPullMode(string $PullMode) 设置<p>拉取方式</p>
 * @method CrossAccountConfig getCrossAccountConfig() 获取<p>跨账号拉取配置 【后端校验】 PullMode == <code>CROSS_ACCOUNT</code> 时必填</p>
 * @method void setCrossAccountConfig(CrossAccountConfig $CrossAccountConfig) 设置<p>跨账号拉取配置 【后端校验】 PullMode == <code>CROSS_ACCOUNT</code> 时必填</p>
 * @method string getLogStartTime() 获取<p>日志时间范围起始，RFC3339 格式，如 <code>2026-04-01T10:00:00+08:00</code></p>
 * @method void setLogStartTime(string $LogStartTime) 设置<p>日志时间范围起始，RFC3339 格式，如 <code>2026-04-01T10:00:00+08:00</code></p>
 * @method string getLogEndTime() 获取<p>日志时间范围结束，RFC3339 格式，如 <code>2026-04-01T11:00:00+08:00</code></p>
 * @method void setLogEndTime(string $LogEndTime) 设置<p>日志时间范围结束，RFC3339 格式，如 <code>2026-04-01T11:00:00+08:00</code></p>
 * @method string getFilterQuery() 获取<p>筛选条件，JSON 格式的字符串，用于过滤需要拉取的日志</p>
 * @method void setFilterQuery(string $FilterQuery) 设置<p>筛选条件，JSON 格式的字符串，用于过滤需要拉取的日志</p>
 * @method string getLogSetId() 获取<p>日志集 ID（CLS LogSet）</p>
 * @method void setLogSetId(string $LogSetId) 设置<p>日志集 ID（CLS LogSet）</p>
 * @method string getLogTopicId() 获取<p>日志主题 ID（CLS LogTopic）</p>
 * @method void setLogTopicId(string $LogTopicId) 设置<p>日志主题 ID（CLS LogTopic）</p>
 * @method string getLogTotalNumber() 获取<p>拉取到的日志总条数</p>
 * @method void setLogTotalNumber(string $LogTotalNumber) 设置<p>拉取到的日志总条数</p>
 * @method string getRegion() 获取<p>CLS 日志所在地域（如 &#39;ap-guangzhou&#39; 广州、&#39;ap-shanghai&#39; 上海）</p>
 * @method void setRegion(string $Region) 设置<p>CLS 日志所在地域（如 &#39;ap-guangzhou&#39; 广州、&#39;ap-shanghai&#39; 上海）</p>
 */
class LogPullConfig extends AbstractModel
{
    /**
     * @var string <p>拉取方式</p>
     */
    public $PullMode;

    /**
     * @var CrossAccountConfig <p>跨账号拉取配置 【后端校验】 PullMode == <code>CROSS_ACCOUNT</code> 时必填</p>
     */
    public $CrossAccountConfig;

    /**
     * @var string <p>日志时间范围起始，RFC3339 格式，如 <code>2026-04-01T10:00:00+08:00</code></p>
     */
    public $LogStartTime;

    /**
     * @var string <p>日志时间范围结束，RFC3339 格式，如 <code>2026-04-01T11:00:00+08:00</code></p>
     */
    public $LogEndTime;

    /**
     * @var string <p>筛选条件，JSON 格式的字符串，用于过滤需要拉取的日志</p>
     */
    public $FilterQuery;

    /**
     * @var string <p>日志集 ID（CLS LogSet）</p>
     */
    public $LogSetId;

    /**
     * @var string <p>日志主题 ID（CLS LogTopic）</p>
     */
    public $LogTopicId;

    /**
     * @var string <p>拉取到的日志总条数</p>
     */
    public $LogTotalNumber;

    /**
     * @var string <p>CLS 日志所在地域（如 &#39;ap-guangzhou&#39; 广州、&#39;ap-shanghai&#39; 上海）</p>
     */
    public $Region;

    /**
     * @param string $PullMode <p>拉取方式</p>
     * @param CrossAccountConfig $CrossAccountConfig <p>跨账号拉取配置 【后端校验】 PullMode == <code>CROSS_ACCOUNT</code> 时必填</p>
     * @param string $LogStartTime <p>日志时间范围起始，RFC3339 格式，如 <code>2026-04-01T10:00:00+08:00</code></p>
     * @param string $LogEndTime <p>日志时间范围结束，RFC3339 格式，如 <code>2026-04-01T11:00:00+08:00</code></p>
     * @param string $FilterQuery <p>筛选条件，JSON 格式的字符串，用于过滤需要拉取的日志</p>
     * @param string $LogSetId <p>日志集 ID（CLS LogSet）</p>
     * @param string $LogTopicId <p>日志主题 ID（CLS LogTopic）</p>
     * @param string $LogTotalNumber <p>拉取到的日志总条数</p>
     * @param string $Region <p>CLS 日志所在地域（如 &#39;ap-guangzhou&#39; 广州、&#39;ap-shanghai&#39; 上海）</p>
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
        if (array_key_exists("PullMode",$param) and $param["PullMode"] !== null) {
            $this->PullMode = $param["PullMode"];
        }

        if (array_key_exists("CrossAccountConfig",$param) and $param["CrossAccountConfig"] !== null) {
            $this->CrossAccountConfig = new CrossAccountConfig();
            $this->CrossAccountConfig->deserialize($param["CrossAccountConfig"]);
        }

        if (array_key_exists("LogStartTime",$param) and $param["LogStartTime"] !== null) {
            $this->LogStartTime = $param["LogStartTime"];
        }

        if (array_key_exists("LogEndTime",$param) and $param["LogEndTime"] !== null) {
            $this->LogEndTime = $param["LogEndTime"];
        }

        if (array_key_exists("FilterQuery",$param) and $param["FilterQuery"] !== null) {
            $this->FilterQuery = $param["FilterQuery"];
        }

        if (array_key_exists("LogSetId",$param) and $param["LogSetId"] !== null) {
            $this->LogSetId = $param["LogSetId"];
        }

        if (array_key_exists("LogTopicId",$param) and $param["LogTopicId"] !== null) {
            $this->LogTopicId = $param["LogTopicId"];
        }

        if (array_key_exists("LogTotalNumber",$param) and $param["LogTotalNumber"] !== null) {
            $this->LogTotalNumber = $param["LogTotalNumber"];
        }

        if (array_key_exists("Region",$param) and $param["Region"] !== null) {
            $this->Region = $param["Region"];
        }
    }
}
