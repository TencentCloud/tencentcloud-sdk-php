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
namespace TencentCloud\Teo\V20220901\Models;
use TencentCloud\Common\AbstractModel;

/**
 * CreateRealtimeLogDeliveryTask请求参数结构体
 *
 * @method string getZoneId() 获取<p>站点 ID。</p>
 * @method void setZoneId(string $ZoneId) 设置<p>站点 ID。</p>
 * @method string getArea() 获取<p>数据投递区域，可选值：<ul><li>mainland：中国大陆境内；</li><li>overseas：全球（不含中国大陆）。</li></ul></p>
 * @method void setArea(string $Area) 设置<p>数据投递区域，可选值：<ul><li>mainland：中国大陆境内；</li><li>overseas：全球（不含中国大陆）。</li></ul></p>
 * @method string getLogType() 获取<p>数据投递类型，可选值：<ul><li>l7-access-logs：七层访问日志；</li><li>application：四层代理日志；</li><li>function：边缘函数运行日志；</li><li>web-attack：托管规则日志；</li></ul>以下类型日志合并入 l7-access-logs，不再支持新增：</p><ul><li>domain：站点加速日志；</li><li>web-rateLiming：速率限制和 CC 攻击防护日志；</li><li>web-rule：自定义规则日志；</li><li>web-bot：Bot 管理日志。</li></ul>
 * @method void setLogType(string $LogType) 设置<p>数据投递类型，可选值：<ul><li>l7-access-logs：七层访问日志；</li><li>application：四层代理日志；</li><li>function：边缘函数运行日志；</li><li>web-attack：托管规则日志；</li></ul>以下类型日志合并入 l7-access-logs，不再支持新增：</p><ul><li>domain：站点加速日志；</li><li>web-rateLiming：速率限制和 CC 攻击防护日志；</li><li>web-rule：自定义规则日志；</li><li>web-bot：Bot 管理日志。</li></ul>
 * @method string getTaskName() 获取<p>实时日志投递任务的名称，格式为数字、英文、-和_组合，最多 200 个字符。</p>
 * @method void setTaskName(string $TaskName) 设置<p>实时日志投递任务的名称，格式为数字、英文、-和_组合，最多 200 个字符。</p>
 * @method string getTaskType() 获取<p>实时日志投递任务类型，取值有：</p><ul><li>cls: 推送到腾讯云 CLS；</li><li>custom_endpoint：推送到自定义 HTTP(S) 地址；</li><li>s3：推送到 S3 兼容（兼容 SigV4 鉴权算法）的对象存储的地址，当 <code>LogType = web-attack</code> 时不支持该任务类型；</li><li>aws_s3：推送到 AWS S3 存储桶地址，使用 IAM 角色授权，免长期密钥，仅适用于 AWS 原生 S3；</li><li>edgeone_logstore：推送到 EdgeOne 日志库，作为<a href="https://cloud.tencent.com/document/product/1552/124661"> EdgeOne 日志分析</a> 的数据来源。仅当 <code>LogType = l7-access-logs</code> 或 <code>web-attack</code> 时支持。</li><li><s>log_analysis：推送到 EdgeOne 日志分析。</s><strong>注意</strong>：此类型已废弃不再支持新增，如需继续推送日志到 EdgeOne 日志分析功能使用，请使用 edgeone_logstore 作为替代。</li></ul><p></p>
 * @method void setTaskType(string $TaskType) 设置<p>实时日志投递任务类型，取值有：</p><ul><li>cls: 推送到腾讯云 CLS；</li><li>custom_endpoint：推送到自定义 HTTP(S) 地址；</li><li>s3：推送到 S3 兼容（兼容 SigV4 鉴权算法）的对象存储的地址，当 <code>LogType = web-attack</code> 时不支持该任务类型；</li><li>aws_s3：推送到 AWS S3 存储桶地址，使用 IAM 角色授权，免长期密钥，仅适用于 AWS 原生 S3；</li><li>edgeone_logstore：推送到 EdgeOne 日志库，作为<a href="https://cloud.tencent.com/document/product/1552/124661"> EdgeOne 日志分析</a> 的数据来源。仅当 <code>LogType = l7-access-logs</code> 或 <code>web-attack</code> 时支持。</li><li><s>log_analysis：推送到 EdgeOne 日志分析。</s><strong>注意</strong>：此类型已废弃不再支持新增，如需继续推送日志到 EdgeOne 日志分析功能使用，请使用 edgeone_logstore 作为替代。</li></ul><p></p>
 * @method array getEntityList() 获取<p>实时日志投递任务对应的实体列表。取值示例如下：<ul><li>七层域名：domain.example.com</li><li>四层代理实例：sid-2s69eb5wcms7</li><li>边缘函数实例：test-zone-2mxigizoh9l9-1257626257</li></ul></p><p>取值参考：<a href="https://cloud.tencent.com/document/api/1552/103413">DescribeL4Proxy</a></p>
 * @method void setEntityList(array $EntityList) 设置<p>实时日志投递任务对应的实体列表。取值示例如下：<ul><li>七层域名：domain.example.com</li><li>四层代理实例：sid-2s69eb5wcms7</li><li>边缘函数实例：test-zone-2mxigizoh9l9-1257626257</li></ul></p><p>取值参考：<a href="https://cloud.tencent.com/document/api/1552/103413">DescribeL4Proxy</a></p>
 * @method array getFields() 获取<p>投递的预设字段列表。取值参考：<ul><li><a href="https://cloud.tencent.com/document/product/1552/105791">七层访问日志（站点加速日志）</a></li><li><a href="https://cloud.tencent.com/document/product/1552/105792">四层代理日志</a></li><li><a href="https://cloud.tencent.com/document/product/1552/115585">边缘函数运行日志</a></li></ul></p><p>取值参考：DescribeLogFields</p>
 * @method void setFields(array $Fields) 设置<p>投递的预设字段列表。取值参考：<ul><li><a href="https://cloud.tencent.com/document/product/1552/105791">七层访问日志（站点加速日志）</a></li><li><a href="https://cloud.tencent.com/document/product/1552/105792">四层代理日志</a></li><li><a href="https://cloud.tencent.com/document/product/1552/115585">边缘函数运行日志</a></li></ul></p><p>取值参考：DescribeLogFields</p>
 * @method array getCustomFields() 获取<p>投递的自定义字段列表，支持在 HTTP 请求头、响应头、Cookie、请求正文中提取指定内容。<br>自定义字段名称不能重复，仅七层访问日志（LogType= l7-access-logs 或 domain）支持添加自定义字段。<br>允许配置的自定义字段个数有配额限制，如遇配额不足请 [联系我们](https://cloud.tencent.com/online-service?from=sales&amp;source=PRESALE)。</p>
 * @method void setCustomFields(array $CustomFields) 设置<p>投递的自定义字段列表，支持在 HTTP 请求头、响应头、Cookie、请求正文中提取指定内容。<br>自定义字段名称不能重复，仅七层访问日志（LogType= l7-access-logs 或 domain）支持添加自定义字段。<br>允许配置的自定义字段个数有配额限制，如遇配额不足请 [联系我们](https://cloud.tencent.com/online-service?from=sales&amp;source=PRESALE)。</p>
 * @method array getCustomExpressionFields() 获取<p>投递的自定义表达式字段列表，可以通过自定义日志推送字段名称和取值表达式，实现个性化的实时日志内容推送，使用详情见 [自定义日志字段表达式](https://cloud.tencent.com/document/product/1552/105794)。<br>仅七层访问日志（LogType= l7-access-logs 或 domain）支持添加自定义字段。<br>允许配置的自定义字段个数有配额限制，如遇配额不足请 [联系我们](https://cloud.tencent.com/online-service?from=sales&amp;source=PRESALE) 。<br>**注意**：若 CustomExpressionFields 中存在命名 与 Fields 和 CustomFields 中同名的字段，以  CustomExpressionFields 中的取值为准。</p>
 * @method void setCustomExpressionFields(array $CustomExpressionFields) 设置<p>投递的自定义表达式字段列表，可以通过自定义日志推送字段名称和取值表达式，实现个性化的实时日志内容推送，使用详情见 [自定义日志字段表达式](https://cloud.tencent.com/document/product/1552/105794)。<br>仅七层访问日志（LogType= l7-access-logs 或 domain）支持添加自定义字段。<br>允许配置的自定义字段个数有配额限制，如遇配额不足请 [联系我们](https://cloud.tencent.com/online-service?from=sales&amp;source=PRESALE) 。<br>**注意**：若 CustomExpressionFields 中存在命名 与 Fields 和 CustomFields 中同名的字段，以  CustomExpressionFields 中的取值为准。</p>
 * @method array getDeliveryConditions() 获取<p>日志投递的过滤条件，不填表示投递全量日志。</p>
 * @method void setDeliveryConditions(array $DeliveryConditions) 设置<p>日志投递的过滤条件，不填表示投递全量日志。</p>
 * @method integer getSample() 获取<p>采样比例，采用千分制，取值范围为1-1000，例如：填写 605 表示采样比例为 60.5%。不填表示采样比例为 100%。</p>
 * @method void setSample(integer $Sample) 设置<p>采样比例，采用千分制，取值范围为1-1000，例如：填写 605 表示采样比例为 60.5%。不填表示采样比例为 100%。</p>
 * @method LogFormat getLogFormat() 获取<p>日志投递的输出格式，使用详情见 <a href="https://cloud.tencent.com/document/product/1552/110448">自定义日志输出格式</a>。不填表示为默认格式，默认格式逻辑如下：<ul><li>当 TaskType 取值为 custom_endpoint 时，默认格式为多个 JSON 对象组成的数组，每个 JSON 对象为一条日志；</li><li>当 TaskType 取值为 s3 或 aws_s3 时，默认格式为 JSON Lines；</li></ul>特别地，当 TaskType 取值为 cls 或 log_analysis 时，LogFormat.FormatType 的值只能为 json，且 LogFormat 中其他参数将被忽略，建议不传 LogFormat。</p>
 * @method void setLogFormat(LogFormat $LogFormat) 设置<p>日志投递的输出格式，使用详情见 <a href="https://cloud.tencent.com/document/product/1552/110448">自定义日志输出格式</a>。不填表示为默认格式，默认格式逻辑如下：<ul><li>当 TaskType 取值为 custom_endpoint 时，默认格式为多个 JSON 对象组成的数组，每个 JSON 对象为一条日志；</li><li>当 TaskType 取值为 s3 或 aws_s3 时，默认格式为 JSON Lines；</li></ul>特别地，当 TaskType 取值为 cls 或 log_analysis 时，LogFormat.FormatType 的值只能为 json，且 LogFormat 中其他参数将被忽略，建议不传 LogFormat。</p>
 * @method CLSTopic getCLS() 获取<p>CLS 的配置信息。当 TaskType 取值为 cls 时，该参数必填。</p>
 * @method void setCLS(CLSTopic $CLS) 设置<p>CLS 的配置信息。当 TaskType 取值为 cls 时，该参数必填。</p>
 * @method CustomEndpoint getCustomEndpoint() 获取<p>自定义 HTTP 服务的配置信息。当 TaskType 取值为 custom_endpoint 时，该参数必填。</p>
 * @method void setCustomEndpoint(CustomEndpoint $CustomEndpoint) 设置<p>自定义 HTTP 服务的配置信息。当 TaskType 取值为 custom_endpoint 时，该参数必填。</p>
 * @method S3 getS3() 获取<p>S3 兼容（兼容 SigV4 鉴权算法）的对象存储的配置信息。当 TaskType 取值为 s3 时，该参数必填。</p>
 * @method void setS3(S3 $S3) 设置<p>S3 兼容（兼容 SigV4 鉴权算法）的对象存储的配置信息。当 TaskType 取值为 s3 时，该参数必填。</p>
 * @method AWSS3 getAWSS3() 获取<p>AWS S3 的对象存储的配置信息，使用 IAM 角色授权，免长期密钥，仅适用于 AWS 原生 S3 。当 TaskType 为 aws_s3 时，该参数必填。</p>
 * @method void setAWSS3(AWSS3 $AWSS3) 设置<p>AWS S3 的对象存储的配置信息，使用 IAM 角色授权，免长期密钥，仅适用于 AWS 原生 S3 。当 TaskType 为 aws_s3 时，该参数必填。</p>
 * @method LogStoreDeliveryInfo getLogStoreDeliveryInfo() 获取<p>推送到 EdgeOne 日志库的配置信息，作为 <a href="https://cloud.tencent.com/document/product/1552/124661"> EdgeOne 日志分析</a>  的数据来源。当 <code>TaskType</code> = <code>edgeone_logstore</code> 时，该参数必填。<br>指定的日志库可以是当前账号下任意有权限站点的日志库，允许投递到跨站点的日志库。<br>可通过 <code>DescribeLogStores</code> 查询当前拥有的日志库，仅可选择 <code>LogType</code> + <code>Area</code> 与当前推送任务相同的日志库作为投递目标。<br>若无可用的日志库，可先通过 <code>CreateLogStore</code> 接口创建对应日志库。</p>
 * @method void setLogStoreDeliveryInfo(LogStoreDeliveryInfo $LogStoreDeliveryInfo) 设置<p>推送到 EdgeOne 日志库的配置信息，作为 <a href="https://cloud.tencent.com/document/product/1552/124661"> EdgeOne 日志分析</a>  的数据来源。当 <code>TaskType</code> = <code>edgeone_logstore</code> 时，该参数必填。<br>指定的日志库可以是当前账号下任意有权限站点的日志库，允许投递到跨站点的日志库。<br>可通过 <code>DescribeLogStores</code> 查询当前拥有的日志库，仅可选择 <code>LogType</code> + <code>Area</code> 与当前推送任务相同的日志库作为投递目标。<br>若无可用的日志库，可先通过 <code>CreateLogStore</code> 接口创建对应日志库。</p>
 */
class CreateRealtimeLogDeliveryTaskRequest extends AbstractModel
{
    /**
     * @var string <p>站点 ID。</p>
     */
    public $ZoneId;

    /**
     * @var string <p>数据投递区域，可选值：<ul><li>mainland：中国大陆境内；</li><li>overseas：全球（不含中国大陆）。</li></ul></p>
     */
    public $Area;

    /**
     * @var string <p>数据投递类型，可选值：<ul><li>l7-access-logs：七层访问日志；</li><li>application：四层代理日志；</li><li>function：边缘函数运行日志；</li><li>web-attack：托管规则日志；</li></ul>以下类型日志合并入 l7-access-logs，不再支持新增：</p><ul><li>domain：站点加速日志；</li><li>web-rateLiming：速率限制和 CC 攻击防护日志；</li><li>web-rule：自定义规则日志；</li><li>web-bot：Bot 管理日志。</li></ul>
     */
    public $LogType;

    /**
     * @var string <p>实时日志投递任务的名称，格式为数字、英文、-和_组合，最多 200 个字符。</p>
     */
    public $TaskName;

    /**
     * @var string <p>实时日志投递任务类型，取值有：</p><ul><li>cls: 推送到腾讯云 CLS；</li><li>custom_endpoint：推送到自定义 HTTP(S) 地址；</li><li>s3：推送到 S3 兼容（兼容 SigV4 鉴权算法）的对象存储的地址，当 <code>LogType = web-attack</code> 时不支持该任务类型；</li><li>aws_s3：推送到 AWS S3 存储桶地址，使用 IAM 角色授权，免长期密钥，仅适用于 AWS 原生 S3；</li><li>edgeone_logstore：推送到 EdgeOne 日志库，作为<a href="https://cloud.tencent.com/document/product/1552/124661"> EdgeOne 日志分析</a> 的数据来源。仅当 <code>LogType = l7-access-logs</code> 或 <code>web-attack</code> 时支持。</li><li><s>log_analysis：推送到 EdgeOne 日志分析。</s><strong>注意</strong>：此类型已废弃不再支持新增，如需继续推送日志到 EdgeOne 日志分析功能使用，请使用 edgeone_logstore 作为替代。</li></ul><p></p>
     */
    public $TaskType;

    /**
     * @var array <p>实时日志投递任务对应的实体列表。取值示例如下：<ul><li>七层域名：domain.example.com</li><li>四层代理实例：sid-2s69eb5wcms7</li><li>边缘函数实例：test-zone-2mxigizoh9l9-1257626257</li></ul></p><p>取值参考：<a href="https://cloud.tencent.com/document/api/1552/103413">DescribeL4Proxy</a></p>
     */
    public $EntityList;

    /**
     * @var array <p>投递的预设字段列表。取值参考：<ul><li><a href="https://cloud.tencent.com/document/product/1552/105791">七层访问日志（站点加速日志）</a></li><li><a href="https://cloud.tencent.com/document/product/1552/105792">四层代理日志</a></li><li><a href="https://cloud.tencent.com/document/product/1552/115585">边缘函数运行日志</a></li></ul></p><p>取值参考：DescribeLogFields</p>
     */
    public $Fields;

    /**
     * @var array <p>投递的自定义字段列表，支持在 HTTP 请求头、响应头、Cookie、请求正文中提取指定内容。<br>自定义字段名称不能重复，仅七层访问日志（LogType= l7-access-logs 或 domain）支持添加自定义字段。<br>允许配置的自定义字段个数有配额限制，如遇配额不足请 [联系我们](https://cloud.tencent.com/online-service?from=sales&amp;source=PRESALE)。</p>
     */
    public $CustomFields;

    /**
     * @var array <p>投递的自定义表达式字段列表，可以通过自定义日志推送字段名称和取值表达式，实现个性化的实时日志内容推送，使用详情见 [自定义日志字段表达式](https://cloud.tencent.com/document/product/1552/105794)。<br>仅七层访问日志（LogType= l7-access-logs 或 domain）支持添加自定义字段。<br>允许配置的自定义字段个数有配额限制，如遇配额不足请 [联系我们](https://cloud.tencent.com/online-service?from=sales&amp;source=PRESALE) 。<br>**注意**：若 CustomExpressionFields 中存在命名 与 Fields 和 CustomFields 中同名的字段，以  CustomExpressionFields 中的取值为准。</p>
     */
    public $CustomExpressionFields;

    /**
     * @var array <p>日志投递的过滤条件，不填表示投递全量日志。</p>
     */
    public $DeliveryConditions;

    /**
     * @var integer <p>采样比例，采用千分制，取值范围为1-1000，例如：填写 605 表示采样比例为 60.5%。不填表示采样比例为 100%。</p>
     */
    public $Sample;

    /**
     * @var LogFormat <p>日志投递的输出格式，使用详情见 <a href="https://cloud.tencent.com/document/product/1552/110448">自定义日志输出格式</a>。不填表示为默认格式，默认格式逻辑如下：<ul><li>当 TaskType 取值为 custom_endpoint 时，默认格式为多个 JSON 对象组成的数组，每个 JSON 对象为一条日志；</li><li>当 TaskType 取值为 s3 或 aws_s3 时，默认格式为 JSON Lines；</li></ul>特别地，当 TaskType 取值为 cls 或 log_analysis 时，LogFormat.FormatType 的值只能为 json，且 LogFormat 中其他参数将被忽略，建议不传 LogFormat。</p>
     */
    public $LogFormat;

    /**
     * @var CLSTopic <p>CLS 的配置信息。当 TaskType 取值为 cls 时，该参数必填。</p>
     */
    public $CLS;

    /**
     * @var CustomEndpoint <p>自定义 HTTP 服务的配置信息。当 TaskType 取值为 custom_endpoint 时，该参数必填。</p>
     */
    public $CustomEndpoint;

    /**
     * @var S3 <p>S3 兼容（兼容 SigV4 鉴权算法）的对象存储的配置信息。当 TaskType 取值为 s3 时，该参数必填。</p>
     */
    public $S3;

    /**
     * @var AWSS3 <p>AWS S3 的对象存储的配置信息，使用 IAM 角色授权，免长期密钥，仅适用于 AWS 原生 S3 。当 TaskType 为 aws_s3 时，该参数必填。</p>
     */
    public $AWSS3;

    /**
     * @var LogStoreDeliveryInfo <p>推送到 EdgeOne 日志库的配置信息，作为 <a href="https://cloud.tencent.com/document/product/1552/124661"> EdgeOne 日志分析</a>  的数据来源。当 <code>TaskType</code> = <code>edgeone_logstore</code> 时，该参数必填。<br>指定的日志库可以是当前账号下任意有权限站点的日志库，允许投递到跨站点的日志库。<br>可通过 <code>DescribeLogStores</code> 查询当前拥有的日志库，仅可选择 <code>LogType</code> + <code>Area</code> 与当前推送任务相同的日志库作为投递目标。<br>若无可用的日志库，可先通过 <code>CreateLogStore</code> 接口创建对应日志库。</p>
     */
    public $LogStoreDeliveryInfo;

    /**
     * @param string $ZoneId <p>站点 ID。</p>
     * @param string $Area <p>数据投递区域，可选值：<ul><li>mainland：中国大陆境内；</li><li>overseas：全球（不含中国大陆）。</li></ul></p>
     * @param string $LogType <p>数据投递类型，可选值：<ul><li>l7-access-logs：七层访问日志；</li><li>application：四层代理日志；</li><li>function：边缘函数运行日志；</li><li>web-attack：托管规则日志；</li></ul>以下类型日志合并入 l7-access-logs，不再支持新增：</p><ul><li>domain：站点加速日志；</li><li>web-rateLiming：速率限制和 CC 攻击防护日志；</li><li>web-rule：自定义规则日志；</li><li>web-bot：Bot 管理日志。</li></ul>
     * @param string $TaskName <p>实时日志投递任务的名称，格式为数字、英文、-和_组合，最多 200 个字符。</p>
     * @param string $TaskType <p>实时日志投递任务类型，取值有：</p><ul><li>cls: 推送到腾讯云 CLS；</li><li>custom_endpoint：推送到自定义 HTTP(S) 地址；</li><li>s3：推送到 S3 兼容（兼容 SigV4 鉴权算法）的对象存储的地址，当 <code>LogType = web-attack</code> 时不支持该任务类型；</li><li>aws_s3：推送到 AWS S3 存储桶地址，使用 IAM 角色授权，免长期密钥，仅适用于 AWS 原生 S3；</li><li>edgeone_logstore：推送到 EdgeOne 日志库，作为<a href="https://cloud.tencent.com/document/product/1552/124661"> EdgeOne 日志分析</a> 的数据来源。仅当 <code>LogType = l7-access-logs</code> 或 <code>web-attack</code> 时支持。</li><li><s>log_analysis：推送到 EdgeOne 日志分析。</s><strong>注意</strong>：此类型已废弃不再支持新增，如需继续推送日志到 EdgeOne 日志分析功能使用，请使用 edgeone_logstore 作为替代。</li></ul><p></p>
     * @param array $EntityList <p>实时日志投递任务对应的实体列表。取值示例如下：<ul><li>七层域名：domain.example.com</li><li>四层代理实例：sid-2s69eb5wcms7</li><li>边缘函数实例：test-zone-2mxigizoh9l9-1257626257</li></ul></p><p>取值参考：<a href="https://cloud.tencent.com/document/api/1552/103413">DescribeL4Proxy</a></p>
     * @param array $Fields <p>投递的预设字段列表。取值参考：<ul><li><a href="https://cloud.tencent.com/document/product/1552/105791">七层访问日志（站点加速日志）</a></li><li><a href="https://cloud.tencent.com/document/product/1552/105792">四层代理日志</a></li><li><a href="https://cloud.tencent.com/document/product/1552/115585">边缘函数运行日志</a></li></ul></p><p>取值参考：DescribeLogFields</p>
     * @param array $CustomFields <p>投递的自定义字段列表，支持在 HTTP 请求头、响应头、Cookie、请求正文中提取指定内容。<br>自定义字段名称不能重复，仅七层访问日志（LogType= l7-access-logs 或 domain）支持添加自定义字段。<br>允许配置的自定义字段个数有配额限制，如遇配额不足请 [联系我们](https://cloud.tencent.com/online-service?from=sales&amp;source=PRESALE)。</p>
     * @param array $CustomExpressionFields <p>投递的自定义表达式字段列表，可以通过自定义日志推送字段名称和取值表达式，实现个性化的实时日志内容推送，使用详情见 [自定义日志字段表达式](https://cloud.tencent.com/document/product/1552/105794)。<br>仅七层访问日志（LogType= l7-access-logs 或 domain）支持添加自定义字段。<br>允许配置的自定义字段个数有配额限制，如遇配额不足请 [联系我们](https://cloud.tencent.com/online-service?from=sales&amp;source=PRESALE) 。<br>**注意**：若 CustomExpressionFields 中存在命名 与 Fields 和 CustomFields 中同名的字段，以  CustomExpressionFields 中的取值为准。</p>
     * @param array $DeliveryConditions <p>日志投递的过滤条件，不填表示投递全量日志。</p>
     * @param integer $Sample <p>采样比例，采用千分制，取值范围为1-1000，例如：填写 605 表示采样比例为 60.5%。不填表示采样比例为 100%。</p>
     * @param LogFormat $LogFormat <p>日志投递的输出格式，使用详情见 <a href="https://cloud.tencent.com/document/product/1552/110448">自定义日志输出格式</a>。不填表示为默认格式，默认格式逻辑如下：<ul><li>当 TaskType 取值为 custom_endpoint 时，默认格式为多个 JSON 对象组成的数组，每个 JSON 对象为一条日志；</li><li>当 TaskType 取值为 s3 或 aws_s3 时，默认格式为 JSON Lines；</li></ul>特别地，当 TaskType 取值为 cls 或 log_analysis 时，LogFormat.FormatType 的值只能为 json，且 LogFormat 中其他参数将被忽略，建议不传 LogFormat。</p>
     * @param CLSTopic $CLS <p>CLS 的配置信息。当 TaskType 取值为 cls 时，该参数必填。</p>
     * @param CustomEndpoint $CustomEndpoint <p>自定义 HTTP 服务的配置信息。当 TaskType 取值为 custom_endpoint 时，该参数必填。</p>
     * @param S3 $S3 <p>S3 兼容（兼容 SigV4 鉴权算法）的对象存储的配置信息。当 TaskType 取值为 s3 时，该参数必填。</p>
     * @param AWSS3 $AWSS3 <p>AWS S3 的对象存储的配置信息，使用 IAM 角色授权，免长期密钥，仅适用于 AWS 原生 S3 。当 TaskType 为 aws_s3 时，该参数必填。</p>
     * @param LogStoreDeliveryInfo $LogStoreDeliveryInfo <p>推送到 EdgeOne 日志库的配置信息，作为 <a href="https://cloud.tencent.com/document/product/1552/124661"> EdgeOne 日志分析</a>  的数据来源。当 <code>TaskType</code> = <code>edgeone_logstore</code> 时，该参数必填。<br>指定的日志库可以是当前账号下任意有权限站点的日志库，允许投递到跨站点的日志库。<br>可通过 <code>DescribeLogStores</code> 查询当前拥有的日志库，仅可选择 <code>LogType</code> + <code>Area</code> 与当前推送任务相同的日志库作为投递目标。<br>若无可用的日志库，可先通过 <code>CreateLogStore</code> 接口创建对应日志库。</p>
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
        if (array_key_exists("ZoneId",$param) and $param["ZoneId"] !== null) {
            $this->ZoneId = $param["ZoneId"];
        }

        if (array_key_exists("Area",$param) and $param["Area"] !== null) {
            $this->Area = $param["Area"];
        }

        if (array_key_exists("LogType",$param) and $param["LogType"] !== null) {
            $this->LogType = $param["LogType"];
        }

        if (array_key_exists("TaskName",$param) and $param["TaskName"] !== null) {
            $this->TaskName = $param["TaskName"];
        }

        if (array_key_exists("TaskType",$param) and $param["TaskType"] !== null) {
            $this->TaskType = $param["TaskType"];
        }

        if (array_key_exists("EntityList",$param) and $param["EntityList"] !== null) {
            $this->EntityList = $param["EntityList"];
        }

        if (array_key_exists("Fields",$param) and $param["Fields"] !== null) {
            $this->Fields = $param["Fields"];
        }

        if (array_key_exists("CustomFields",$param) and $param["CustomFields"] !== null) {
            $this->CustomFields = [];
            foreach ($param["CustomFields"] as $key => $value){
                $obj = new CustomField();
                $obj->deserialize($value);
                array_push($this->CustomFields, $obj);
            }
        }

        if (array_key_exists("CustomExpressionFields",$param) and $param["CustomExpressionFields"] !== null) {
            $this->CustomExpressionFields = [];
            foreach ($param["CustomExpressionFields"] as $key => $value){
                $obj = new CustomExpressionField();
                $obj->deserialize($value);
                array_push($this->CustomExpressionFields, $obj);
            }
        }

        if (array_key_exists("DeliveryConditions",$param) and $param["DeliveryConditions"] !== null) {
            $this->DeliveryConditions = [];
            foreach ($param["DeliveryConditions"] as $key => $value){
                $obj = new DeliveryCondition();
                $obj->deserialize($value);
                array_push($this->DeliveryConditions, $obj);
            }
        }

        if (array_key_exists("Sample",$param) and $param["Sample"] !== null) {
            $this->Sample = $param["Sample"];
        }

        if (array_key_exists("LogFormat",$param) and $param["LogFormat"] !== null) {
            $this->LogFormat = new LogFormat();
            $this->LogFormat->deserialize($param["LogFormat"]);
        }

        if (array_key_exists("CLS",$param) and $param["CLS"] !== null) {
            $this->CLS = new CLSTopic();
            $this->CLS->deserialize($param["CLS"]);
        }

        if (array_key_exists("CustomEndpoint",$param) and $param["CustomEndpoint"] !== null) {
            $this->CustomEndpoint = new CustomEndpoint();
            $this->CustomEndpoint->deserialize($param["CustomEndpoint"]);
        }

        if (array_key_exists("S3",$param) and $param["S3"] !== null) {
            $this->S3 = new S3();
            $this->S3->deserialize($param["S3"]);
        }

        if (array_key_exists("AWSS3",$param) and $param["AWSS3"] !== null) {
            $this->AWSS3 = new AWSS3();
            $this->AWSS3->deserialize($param["AWSS3"]);
        }

        if (array_key_exists("LogStoreDeliveryInfo",$param) and $param["LogStoreDeliveryInfo"] !== null) {
            $this->LogStoreDeliveryInfo = new LogStoreDeliveryInfo();
            $this->LogStoreDeliveryInfo->deserialize($param["LogStoreDeliveryInfo"]);
        }
    }
}
