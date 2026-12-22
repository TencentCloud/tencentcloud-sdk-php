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
 * 定时任务结构化提示词块（与 ChatDataClaw prompt[] 对齐）：文件类块的临时签名 URL 不可持久化，后端按 Name 与 Files 匹配存稳定引用、执行时现签
 *
 * @method string getType() 获取块类型：text / resource_link / image / resource（与对话 ChatDataClaw 一致；选表/选指标块暂不支持）
 * @method void setType(string $Type) 设置块类型：text / resource_link / image / resource（与对话 ChatDataClaw 一致；选表/选指标块暂不支持）
 * @method string getText() 获取文本内容（type=text 时必填非空）
 * @method void setText(string $Text) 设置文本内容（type=text 时必填非空）
 * @method string getUri() 获取资源 URI（resource_link 块必填；为临时签名 URL，后端按 Name 与 Files 匹配转存稳定引用、执行时现签；纯外链原样存储，失效风险由调用方自担）
 * @method void setUri(string $Uri) 设置资源 URI（resource_link 块必填；为临时签名 URL，后端按 Name 与 Files 匹配转存稳定引用、执行时现签；纯外链原样存储，失效风险由调用方自担）
 * @method string getName() 获取资源名（原始文件名；resource_link/image 块与 Files.Name 匹配的关键键）
 * @method void setName(string $Name) 设置资源名（原始文件名；resource_link/image 块与 Files.Name 匹配的关键键）
 * @method string getTitle() 获取展示标题（可空）
 * @method void setTitle(string $Title) 设置展示标题（可空）
 * @method string getMimeType() 获取MIME 类型
 * @method void setMimeType(string $MimeType) 设置MIME 类型
 * @method string getMetaJson() 获取前端 _meta 扁平结构的 JSON 字符串透传（含 base64 内嵌图片等；后端不解析、原样存储与回放）
 * @method void setMetaJson(string $MetaJson) 设置前端 _meta 扁平结构的 JSON 字符串透传（含 base64 内嵌图片等；后端不解析、原样存储与回放）
 * @method string getCatalogSource() 获取<p>选表块服务端字段：Catalog 来源（仅 uri=databuddy://table/... 有意义；仅供后端绑定分析空间，不透传 ACP）</p>
 * @method void setCatalogSource(string $CatalogSource) 设置<p>选表块服务端字段：Catalog 来源（仅 uri=databuddy://table/... 有意义；仅供后端绑定分析空间，不透传 ACP）</p>
 * @method string getConnectionId() 获取<p>选表块服务端字段：直连数据源连接 ID（与 CatalogSource 配套；仅供后端绑定分析空间，不透传 ACP）</p>
 * @method void setConnectionId(string $ConnectionId) 设置<p>选表块服务端字段：直连数据源连接 ID（与 CatalogSource 配套；仅供后端绑定分析空间，不透传 ACP）</p>
 * @method string getResourceId() 获取<p>选指标块服务端字段：指标模型 ID（非表 uri 的 resource_link 块；仅供后端写入分析空间，不透传 ACP）</p>
 * @method void setResourceId(string $ResourceId) 设置<p>选指标块服务端字段：指标模型 ID（非表 uri 的 resource_link 块；仅供后端写入分析空间，不透传 ACP）</p>
 */
class ScheduledTaskPromptBlock extends AbstractModel
{
    /**
     * @var string 块类型：text / resource_link / image / resource（与对话 ChatDataClaw 一致；选表/选指标块暂不支持）
     */
    public $Type;

    /**
     * @var string 文本内容（type=text 时必填非空）
     */
    public $Text;

    /**
     * @var string 资源 URI（resource_link 块必填；为临时签名 URL，后端按 Name 与 Files 匹配转存稳定引用、执行时现签；纯外链原样存储，失效风险由调用方自担）
     */
    public $Uri;

    /**
     * @var string 资源名（原始文件名；resource_link/image 块与 Files.Name 匹配的关键键）
     */
    public $Name;

    /**
     * @var string 展示标题（可空）
     */
    public $Title;

    /**
     * @var string MIME 类型
     */
    public $MimeType;

    /**
     * @var string 前端 _meta 扁平结构的 JSON 字符串透传（含 base64 内嵌图片等；后端不解析、原样存储与回放）
     */
    public $MetaJson;

    /**
     * @var string <p>选表块服务端字段：Catalog 来源（仅 uri=databuddy://table/... 有意义；仅供后端绑定分析空间，不透传 ACP）</p>
     */
    public $CatalogSource;

    /**
     * @var string <p>选表块服务端字段：直连数据源连接 ID（与 CatalogSource 配套；仅供后端绑定分析空间，不透传 ACP）</p>
     */
    public $ConnectionId;

    /**
     * @var string <p>选指标块服务端字段：指标模型 ID（非表 uri 的 resource_link 块；仅供后端写入分析空间，不透传 ACP）</p>
     */
    public $ResourceId;

    /**
     * @param string $Type 块类型：text / resource_link / image / resource（与对话 ChatDataClaw 一致；选表/选指标块暂不支持）
     * @param string $Text 文本内容（type=text 时必填非空）
     * @param string $Uri 资源 URI（resource_link 块必填；为临时签名 URL，后端按 Name 与 Files 匹配转存稳定引用、执行时现签；纯外链原样存储，失效风险由调用方自担）
     * @param string $Name 资源名（原始文件名；resource_link/image 块与 Files.Name 匹配的关键键）
     * @param string $Title 展示标题（可空）
     * @param string $MimeType MIME 类型
     * @param string $MetaJson 前端 _meta 扁平结构的 JSON 字符串透传（含 base64 内嵌图片等；后端不解析、原样存储与回放）
     * @param string $CatalogSource <p>选表块服务端字段：Catalog 来源（仅 uri=databuddy://table/... 有意义；仅供后端绑定分析空间，不透传 ACP）</p>
     * @param string $ConnectionId <p>选表块服务端字段：直连数据源连接 ID（与 CatalogSource 配套；仅供后端绑定分析空间，不透传 ACP）</p>
     * @param string $ResourceId <p>选指标块服务端字段：指标模型 ID（非表 uri 的 resource_link 块；仅供后端写入分析空间，不透传 ACP）</p>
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
        if (array_key_exists("Type",$param) and $param["Type"] !== null) {
            $this->Type = $param["Type"];
        }

        if (array_key_exists("Text",$param) and $param["Text"] !== null) {
            $this->Text = $param["Text"];
        }

        if (array_key_exists("Uri",$param) and $param["Uri"] !== null) {
            $this->Uri = $param["Uri"];
        }

        if (array_key_exists("Name",$param) and $param["Name"] !== null) {
            $this->Name = $param["Name"];
        }

        if (array_key_exists("Title",$param) and $param["Title"] !== null) {
            $this->Title = $param["Title"];
        }

        if (array_key_exists("MimeType",$param) and $param["MimeType"] !== null) {
            $this->MimeType = $param["MimeType"];
        }

        if (array_key_exists("MetaJson",$param) and $param["MetaJson"] !== null) {
            $this->MetaJson = $param["MetaJson"];
        }

        if (array_key_exists("CatalogSource",$param) and $param["CatalogSource"] !== null) {
            $this->CatalogSource = $param["CatalogSource"];
        }

        if (array_key_exists("ConnectionId",$param) and $param["ConnectionId"] !== null) {
            $this->ConnectionId = $param["ConnectionId"];
        }

        if (array_key_exists("ResourceId",$param) and $param["ResourceId"] !== null) {
            $this->ResourceId = $param["ResourceId"];
        }
    }
}
