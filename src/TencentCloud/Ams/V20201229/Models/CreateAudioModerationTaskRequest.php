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
namespace TencentCloud\Ams\V20201229\Models;
use TencentCloud\Common\AbstractModel;

/**
 * CreateAudioModerationTask请求参数结构体
 *
 * @method array getTasks() 获取<p>该字段表示输入的音频审核任务信息，具体输入内容请参见TaskInput数据结构的详细描述。<br> 备注：最多同时可创建<strong>10个任务</strong>。</p>
 * @method void setTasks(array $Tasks) 设置<p>该字段表示输入的音频审核任务信息，具体输入内容请参见TaskInput数据结构的详细描述。<br> 备注：最多同时可创建<strong>10个任务</strong>。</p>
 * @method string getBizType() 获取<p>该字段表示使用的策略的具体编号，该字段需要先在<a href="https://console.cloud.tencent.com/cms/clouds/manage">内容安全控制台</a>中配置。<br>备注：不同Biztype关联不同的业务场景与识别能力策略，调用前请确认正确的Biztype。</p>
 * @method void setBizType(string $BizType) 设置<p>该字段表示使用的策略的具体编号，该字段需要先在<a href="https://console.cloud.tencent.com/cms/clouds/manage">内容安全控制台</a>中配置。<br>备注：不同Biztype关联不同的业务场景与识别能力策略，调用前请确认正确的Biztype。</p>
 * @method string getType() 获取<p>该字段表示输入的音频审核类型，取值含：<strong>AUDIO</strong>（点播音频）、<strong>LIVE_AUDIO</strong>（直播音频）、<strong>AUDIO_AIGC</strong>（AI生成识别）三种，默认值为AUDIO。</p>
 * @method void setType(string $Type) 设置<p>该字段表示输入的音频审核类型，取值含：<strong>AUDIO</strong>（点播音频）、<strong>LIVE_AUDIO</strong>（直播音频）、<strong>AUDIO_AIGC</strong>（AI生成识别）三种，默认值为AUDIO。</p>
 * @method string getSeed() 获取<p>可选参数，该字段表示回调签名的key信息，用于保证数据的安全性。 签名方法为在返回的HTTP头部添加 X-Signature 的字段，值为： seed + body 的 SHA256 编码和Hex字符串，在收到回调数据后，可以根据返回的body，用 <strong>sha256(seed + body)</strong>, 计算出 <code>X-Signature</code> 进行验证。<br>具体使用实例可参考 <a href="https://cloud.tencent.com/document/product/1219/104000#42dd87d2-580f-46cf-a953-639a787d1eda">回调签名示例</a>。</p>
 * @method void setSeed(string $Seed) 设置<p>可选参数，该字段表示回调签名的key信息，用于保证数据的安全性。 签名方法为在返回的HTTP头部添加 X-Signature 的字段，值为： seed + body 的 SHA256 编码和Hex字符串，在收到回调数据后，可以根据返回的body，用 <strong>sha256(seed + body)</strong>, 计算出 <code>X-Signature</code> 进行验证。<br>具体使用实例可参考 <a href="https://cloud.tencent.com/document/product/1219/104000#42dd87d2-580f-46cf-a953-639a787d1eda">回调签名示例</a>。</p>
 * @method string getCallbackUrl() 获取<p>接收审核信息回调地址。如果设置了该字段，在审核过程中发现违规音频片段结果将发送至该接口。更多详情请参阅<a href="https://cloud.tencent.com/document/product/1219/104000">回调配置说明</a>。</p>
 * @method void setCallbackUrl(string $CallbackUrl) 设置<p>接收审核信息回调地址。如果设置了该字段，在审核过程中发现违规音频片段结果将发送至该接口。更多详情请参阅<a href="https://cloud.tencent.com/document/product/1219/104000">回调配置说明</a>。</p>
 * @method User getUser() 获取<p>该字段表示待检测对象对应的用户相关信息，若填入则可甄别相应违规风险用户</p>
 * @method void setUser(User $User) 设置<p>该字段表示待检测对象对应的用户相关信息，若填入则可甄别相应违规风险用户</p>
 * @method string getBizTag() 获取<p>业务自定义Tag</p>
 * @method void setBizTag(string $BizTag) 设置<p>业务自定义Tag</p>
 */
class CreateAudioModerationTaskRequest extends AbstractModel
{
    /**
     * @var array <p>该字段表示输入的音频审核任务信息，具体输入内容请参见TaskInput数据结构的详细描述。<br> 备注：最多同时可创建<strong>10个任务</strong>。</p>
     */
    public $Tasks;

    /**
     * @var string <p>该字段表示使用的策略的具体编号，该字段需要先在<a href="https://console.cloud.tencent.com/cms/clouds/manage">内容安全控制台</a>中配置。<br>备注：不同Biztype关联不同的业务场景与识别能力策略，调用前请确认正确的Biztype。</p>
     */
    public $BizType;

    /**
     * @var string <p>该字段表示输入的音频审核类型，取值含：<strong>AUDIO</strong>（点播音频）、<strong>LIVE_AUDIO</strong>（直播音频）、<strong>AUDIO_AIGC</strong>（AI生成识别）三种，默认值为AUDIO。</p>
     */
    public $Type;

    /**
     * @var string <p>可选参数，该字段表示回调签名的key信息，用于保证数据的安全性。 签名方法为在返回的HTTP头部添加 X-Signature 的字段，值为： seed + body 的 SHA256 编码和Hex字符串，在收到回调数据后，可以根据返回的body，用 <strong>sha256(seed + body)</strong>, 计算出 <code>X-Signature</code> 进行验证。<br>具体使用实例可参考 <a href="https://cloud.tencent.com/document/product/1219/104000#42dd87d2-580f-46cf-a953-639a787d1eda">回调签名示例</a>。</p>
     */
    public $Seed;

    /**
     * @var string <p>接收审核信息回调地址。如果设置了该字段，在审核过程中发现违规音频片段结果将发送至该接口。更多详情请参阅<a href="https://cloud.tencent.com/document/product/1219/104000">回调配置说明</a>。</p>
     */
    public $CallbackUrl;

    /**
     * @var User <p>该字段表示待检测对象对应的用户相关信息，若填入则可甄别相应违规风险用户</p>
     */
    public $User;

    /**
     * @var string <p>业务自定义Tag</p>
     */
    public $BizTag;

    /**
     * @param array $Tasks <p>该字段表示输入的音频审核任务信息，具体输入内容请参见TaskInput数据结构的详细描述。<br> 备注：最多同时可创建<strong>10个任务</strong>。</p>
     * @param string $BizType <p>该字段表示使用的策略的具体编号，该字段需要先在<a href="https://console.cloud.tencent.com/cms/clouds/manage">内容安全控制台</a>中配置。<br>备注：不同Biztype关联不同的业务场景与识别能力策略，调用前请确认正确的Biztype。</p>
     * @param string $Type <p>该字段表示输入的音频审核类型，取值含：<strong>AUDIO</strong>（点播音频）、<strong>LIVE_AUDIO</strong>（直播音频）、<strong>AUDIO_AIGC</strong>（AI生成识别）三种，默认值为AUDIO。</p>
     * @param string $Seed <p>可选参数，该字段表示回调签名的key信息，用于保证数据的安全性。 签名方法为在返回的HTTP头部添加 X-Signature 的字段，值为： seed + body 的 SHA256 编码和Hex字符串，在收到回调数据后，可以根据返回的body，用 <strong>sha256(seed + body)</strong>, 计算出 <code>X-Signature</code> 进行验证。<br>具体使用实例可参考 <a href="https://cloud.tencent.com/document/product/1219/104000#42dd87d2-580f-46cf-a953-639a787d1eda">回调签名示例</a>。</p>
     * @param string $CallbackUrl <p>接收审核信息回调地址。如果设置了该字段，在审核过程中发现违规音频片段结果将发送至该接口。更多详情请参阅<a href="https://cloud.tencent.com/document/product/1219/104000">回调配置说明</a>。</p>
     * @param User $User <p>该字段表示待检测对象对应的用户相关信息，若填入则可甄别相应违规风险用户</p>
     * @param string $BizTag <p>业务自定义Tag</p>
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
        if (array_key_exists("Tasks",$param) and $param["Tasks"] !== null) {
            $this->Tasks = [];
            foreach ($param["Tasks"] as $key => $value){
                $obj = new TaskInput();
                $obj->deserialize($value);
                array_push($this->Tasks, $obj);
            }
        }

        if (array_key_exists("BizType",$param) and $param["BizType"] !== null) {
            $this->BizType = $param["BizType"];
        }

        if (array_key_exists("Type",$param) and $param["Type"] !== null) {
            $this->Type = $param["Type"];
        }

        if (array_key_exists("Seed",$param) and $param["Seed"] !== null) {
            $this->Seed = $param["Seed"];
        }

        if (array_key_exists("CallbackUrl",$param) and $param["CallbackUrl"] !== null) {
            $this->CallbackUrl = $param["CallbackUrl"];
        }

        if (array_key_exists("User",$param) and $param["User"] !== null) {
            $this->User = new User();
            $this->User->deserialize($param["User"]);
        }

        if (array_key_exists("BizTag",$param) and $param["BizTag"] !== null) {
            $this->BizTag = $param["BizTag"];
        }
    }
}
