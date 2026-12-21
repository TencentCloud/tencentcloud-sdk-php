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
namespace TencentCloud\Vod\V20180717\Models;
use TencentCloud\Common\AbstractModel;

/**
 * CloneViral请求参数结构体
 *
 * @method integer getSubAppId() 获取<p><b>点播<a href="/document/product/266/14574">应用</a> ID。从2023年12月25日起开通点播的客户，如访问点播应用中的资源（无论是默认应用还是新创建的应用），必须将该字段填写为应用 ID。</b></p>
 * @method void setSubAppId(integer $SubAppId) 设置<p><b>点播<a href="/document/product/266/14574">应用</a> ID。从2023年12月25日起开通点播的客户，如访问点播应用中的资源（无论是默认应用还是新创建的应用），必须将该字段填写为应用 ID。</b></p>
 * @method array getFileInfos() 获取<p>参考视频，有且只能有一个。</p>
 * @method void setFileInfos(array $FileInfos) 设置<p>参考视频，有且只能有一个。</p>
 * @method string getMode() 获取<p>生成模式。</p><p>枚举值：</p><ul><li>script： 脚本级爆款复刻。</li><li>motion： 动作级爆款复刻。</li></ul><p>默认值：script</p>
 * @method void setMode(string $Mode) 设置<p>生成模式。</p><p>枚举值：</p><ul><li>script： 脚本级爆款复刻。</li><li>motion： 动作级爆款复刻。</li></ul><p>默认值：script</p>
 * @method CloneViralProduct getProduct() 获取<p>产品信息。当生成模式 为 script 和 motion 时必填。</p>
 * @method void setProduct(CloneViralProduct $Product) 设置<p>产品信息。当生成模式 为 script 和 motion 时必填。</p>
 * @method CloneViralContent getContent() 获取<p>内容/风格相关参数。</p>
 * @method void setContent(CloneViralContent $Content) 设置<p>内容/风格相关参数。</p>
 * @method CloneViralPersona getPersona() 获取<p>模特形象相关参数。</p>
 * @method void setPersona(CloneViralPersona $Persona) 设置<p>模特形象相关参数。</p>
 * @method CloneViralReference getReference() 获取<p>其他参考素材（如背景、服装）。</p>
 * @method void setReference(CloneViralReference $Reference) 设置<p>其他参考素材（如背景、服装）。</p>
 * @method CloneViralOutputConfig getOutputConfig() 获取<p>输出配置信息。</p>
 * @method void setOutputConfig(CloneViralOutputConfig $OutputConfig) 设置<p>输出配置信息。</p>
 * @method string getSessionId() 获取<p>用于去重的识别码，如果三天内曾有过相同的识别码的请求，则本次的请求会返回错误。最长 50 个字符，不带或者带空字符串表示不做去重。</p>
 * @method void setSessionId(string $SessionId) 设置<p>用于去重的识别码，如果三天内曾有过相同的识别码的请求，则本次的请求会返回错误。最长 50 个字符，不带或者带空字符串表示不做去重。</p>
 * @method string getSessionContext() 获取<p>来源上下文，用于透传用户请求信息，音画质重生完成回调将返回该字段值，最长 1000 个字符。</p>
 * @method void setSessionContext(string $SessionContext) 设置<p>来源上下文，用于透传用户请求信息，音画质重生完成回调将返回该字段值，最长 1000 个字符。</p>
 * @method integer getTasksPriority() 获取<p>任务的优先级，数值越大优先级越高，取值范围是 -10 到 10，不填代表 0。</p>
 * @method void setTasksPriority(integer $TasksPriority) 设置<p>任务的优先级，数值越大优先级越高，取值范围是 -10 到 10，不填代表 0。</p>
 * @method string getExtInfo() 获取<p>保留字段，特殊用途时使用。</p>
 * @method void setExtInfo(string $ExtInfo) 设置<p>保留字段，特殊用途时使用。</p>
 */
class CloneViralRequest extends AbstractModel
{
    /**
     * @var integer <p><b>点播<a href="/document/product/266/14574">应用</a> ID。从2023年12月25日起开通点播的客户，如访问点播应用中的资源（无论是默认应用还是新创建的应用），必须将该字段填写为应用 ID。</b></p>
     */
    public $SubAppId;

    /**
     * @var array <p>参考视频，有且只能有一个。</p>
     */
    public $FileInfos;

    /**
     * @var string <p>生成模式。</p><p>枚举值：</p><ul><li>script： 脚本级爆款复刻。</li><li>motion： 动作级爆款复刻。</li></ul><p>默认值：script</p>
     */
    public $Mode;

    /**
     * @var CloneViralProduct <p>产品信息。当生成模式 为 script 和 motion 时必填。</p>
     */
    public $Product;

    /**
     * @var CloneViralContent <p>内容/风格相关参数。</p>
     */
    public $Content;

    /**
     * @var CloneViralPersona <p>模特形象相关参数。</p>
     */
    public $Persona;

    /**
     * @var CloneViralReference <p>其他参考素材（如背景、服装）。</p>
     */
    public $Reference;

    /**
     * @var CloneViralOutputConfig <p>输出配置信息。</p>
     */
    public $OutputConfig;

    /**
     * @var string <p>用于去重的识别码，如果三天内曾有过相同的识别码的请求，则本次的请求会返回错误。最长 50 个字符，不带或者带空字符串表示不做去重。</p>
     */
    public $SessionId;

    /**
     * @var string <p>来源上下文，用于透传用户请求信息，音画质重生完成回调将返回该字段值，最长 1000 个字符。</p>
     */
    public $SessionContext;

    /**
     * @var integer <p>任务的优先级，数值越大优先级越高，取值范围是 -10 到 10，不填代表 0。</p>
     */
    public $TasksPriority;

    /**
     * @var string <p>保留字段，特殊用途时使用。</p>
     */
    public $ExtInfo;

    /**
     * @param integer $SubAppId <p><b>点播<a href="/document/product/266/14574">应用</a> ID。从2023年12月25日起开通点播的客户，如访问点播应用中的资源（无论是默认应用还是新创建的应用），必须将该字段填写为应用 ID。</b></p>
     * @param array $FileInfos <p>参考视频，有且只能有一个。</p>
     * @param string $Mode <p>生成模式。</p><p>枚举值：</p><ul><li>script： 脚本级爆款复刻。</li><li>motion： 动作级爆款复刻。</li></ul><p>默认值：script</p>
     * @param CloneViralProduct $Product <p>产品信息。当生成模式 为 script 和 motion 时必填。</p>
     * @param CloneViralContent $Content <p>内容/风格相关参数。</p>
     * @param CloneViralPersona $Persona <p>模特形象相关参数。</p>
     * @param CloneViralReference $Reference <p>其他参考素材（如背景、服装）。</p>
     * @param CloneViralOutputConfig $OutputConfig <p>输出配置信息。</p>
     * @param string $SessionId <p>用于去重的识别码，如果三天内曾有过相同的识别码的请求，则本次的请求会返回错误。最长 50 个字符，不带或者带空字符串表示不做去重。</p>
     * @param string $SessionContext <p>来源上下文，用于透传用户请求信息，音画质重生完成回调将返回该字段值，最长 1000 个字符。</p>
     * @param integer $TasksPriority <p>任务的优先级，数值越大优先级越高，取值范围是 -10 到 10，不填代表 0。</p>
     * @param string $ExtInfo <p>保留字段，特殊用途时使用。</p>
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
        if (array_key_exists("SubAppId",$param) and $param["SubAppId"] !== null) {
            $this->SubAppId = $param["SubAppId"];
        }

        if (array_key_exists("FileInfos",$param) and $param["FileInfos"] !== null) {
            $this->FileInfos = [];
            foreach ($param["FileInfos"] as $key => $value){
                $obj = new CloneViralInputFileInfo();
                $obj->deserialize($value);
                array_push($this->FileInfos, $obj);
            }
        }

        if (array_key_exists("Mode",$param) and $param["Mode"] !== null) {
            $this->Mode = $param["Mode"];
        }

        if (array_key_exists("Product",$param) and $param["Product"] !== null) {
            $this->Product = new CloneViralProduct();
            $this->Product->deserialize($param["Product"]);
        }

        if (array_key_exists("Content",$param) and $param["Content"] !== null) {
            $this->Content = new CloneViralContent();
            $this->Content->deserialize($param["Content"]);
        }

        if (array_key_exists("Persona",$param) and $param["Persona"] !== null) {
            $this->Persona = new CloneViralPersona();
            $this->Persona->deserialize($param["Persona"]);
        }

        if (array_key_exists("Reference",$param) and $param["Reference"] !== null) {
            $this->Reference = new CloneViralReference();
            $this->Reference->deserialize($param["Reference"]);
        }

        if (array_key_exists("OutputConfig",$param) and $param["OutputConfig"] !== null) {
            $this->OutputConfig = new CloneViralOutputConfig();
            $this->OutputConfig->deserialize($param["OutputConfig"]);
        }

        if (array_key_exists("SessionId",$param) and $param["SessionId"] !== null) {
            $this->SessionId = $param["SessionId"];
        }

        if (array_key_exists("SessionContext",$param) and $param["SessionContext"] !== null) {
            $this->SessionContext = $param["SessionContext"];
        }

        if (array_key_exists("TasksPriority",$param) and $param["TasksPriority"] !== null) {
            $this->TasksPriority = $param["TasksPriority"];
        }

        if (array_key_exists("ExtInfo",$param) and $param["ExtInfo"] !== null) {
            $this->ExtInfo = $param["ExtInfo"];
        }
    }
}
