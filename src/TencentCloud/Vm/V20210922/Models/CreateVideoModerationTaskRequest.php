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
namespace TencentCloud\Vm\V20210922\Models;
use TencentCloud\Common\AbstractModel;

/**
 * CreateVideoModerationTask请求参数结构体
 *
 * @method string getBizType() 获取<p>该字段表示特定审核策略的编号，用于接口调度。需要提前在<a href="https://console.cloud.tencent.com/cms/clouds/manage">内容安全控制台</a>中创建策略后获取该Biztype字段，传入该字段，会根据业务场景在审核时调用相应的审核策略。 备注：Biztype仅为数字、字母与下划线的组合，长度为3-32个字符；不同Biztype关联不同的业务场景与识别能力策略，调用前请确认正确的Biztype。</p>
 * @method void setBizType(string $BizType) 设置<p>该字段表示特定审核策略的编号，用于接口调度。需要提前在<a href="https://console.cloud.tencent.com/cms/clouds/manage">内容安全控制台</a>中创建策略后获取该Biztype字段，传入该字段，会根据业务场景在审核时调用相应的审核策略。 备注：Biztype仅为数字、字母与下划线的组合，长度为3-32个字符；不同Biztype关联不同的业务场景与识别能力策略，调用前请确认正确的Biztype。</p>
 * @method string getType() 获取<p>任务类型：可选VIDEO（点播视频），LIVE_VIDEO（直播视频），VIDEO_AIGC（AI生成检测）</p>
 * @method void setType(string $Type) 设置<p>任务类型：可选VIDEO（点播视频），LIVE_VIDEO（直播视频），VIDEO_AIGC（AI生成检测）</p>
 * @method array getTasks() 获取<p>输入的任务信息，最多可以同时创建10个任务</p>
 * @method void setTasks(array $Tasks) 设置<p>输入的任务信息，最多可以同时创建10个任务</p>
 * @method string getSeed() 获取<p>可选参数，该字段表示回调签名的key信息，用于保证数据的安全性。 签名方法为在返回的HTTP头部添加 X-Signature 的字段，值为： seed + body 的 SHA256 编码和Hex字符串，在收到回调数据后，可以根据返回的body，用 <strong>sha256(seed + body)</strong>, 计算出 <code>X-Signature</code> 进行验证。<br>具体使用实例可参考 <a href="https://cloud.tencent.com/document/product/1265/104001#42dd87d2-580f-46cf-a953-639a787d1eda">回调签名示例</a>。</p>
 * @method void setSeed(string $Seed) 设置<p>可选参数，该字段表示回调签名的key信息，用于保证数据的安全性。 签名方法为在返回的HTTP头部添加 X-Signature 的字段，值为： seed + body 的 SHA256 编码和Hex字符串，在收到回调数据后，可以根据返回的body，用 <strong>sha256(seed + body)</strong>, 计算出 <code>X-Signature</code> 进行验证。<br>具体使用实例可参考 <a href="https://cloud.tencent.com/document/product/1265/104001#42dd87d2-580f-46cf-a953-639a787d1eda">回调签名示例</a>。</p>
 * @method string getCallbackUrl() 获取<p>接收审核信息回调地址。如果设置了该字段，在审核过程中发现违规音频片段和画面截帧结果将发送至该接口。更多详情请参阅<a href="https://cloud.tencent.com/document/product/1265/104001">回调配置说明</a>。</p>
 * @method void setCallbackUrl(string $CallbackUrl) 设置<p>接收审核信息回调地址。如果设置了该字段，在审核过程中发现违规音频片段和画面截帧结果将发送至该接口。更多详情请参阅<a href="https://cloud.tencent.com/document/product/1265/104001">回调配置说明</a>。</p>
 * @method integer getPriority() 获取<p>审核排队优先级。当您有多个视频审核任务排队时，可以根据这个参数控制排队优先级。用于处理插队等逻辑。默认该参数为0</p>
 * @method void setPriority(integer $Priority) 设置<p>审核排队优先级。当您有多个视频审核任务排队时，可以根据这个参数控制排队优先级。用于处理插队等逻辑。默认该参数为0</p>
 * @method User getUser() 获取<p>该字段表示待检测对象对应的用户相关信息，若填入则可甄别相应违规风险用户</p>
 * @method void setUser(User $User) 设置<p>该字段表示待检测对象对应的用户相关信息，若填入则可甄别相应违规风险用户</p>
 * @method string getBizTag() 获取<p>业务自定义Tag</p>
 * @method void setBizTag(string $BizTag) 设置<p>业务自定义Tag</p>
 */
class CreateVideoModerationTaskRequest extends AbstractModel
{
    /**
     * @var string <p>该字段表示特定审核策略的编号，用于接口调度。需要提前在<a href="https://console.cloud.tencent.com/cms/clouds/manage">内容安全控制台</a>中创建策略后获取该Biztype字段，传入该字段，会根据业务场景在审核时调用相应的审核策略。 备注：Biztype仅为数字、字母与下划线的组合，长度为3-32个字符；不同Biztype关联不同的业务场景与识别能力策略，调用前请确认正确的Biztype。</p>
     */
    public $BizType;

    /**
     * @var string <p>任务类型：可选VIDEO（点播视频），LIVE_VIDEO（直播视频），VIDEO_AIGC（AI生成检测）</p>
     */
    public $Type;

    /**
     * @var array <p>输入的任务信息，最多可以同时创建10个任务</p>
     */
    public $Tasks;

    /**
     * @var string <p>可选参数，该字段表示回调签名的key信息，用于保证数据的安全性。 签名方法为在返回的HTTP头部添加 X-Signature 的字段，值为： seed + body 的 SHA256 编码和Hex字符串，在收到回调数据后，可以根据返回的body，用 <strong>sha256(seed + body)</strong>, 计算出 <code>X-Signature</code> 进行验证。<br>具体使用实例可参考 <a href="https://cloud.tencent.com/document/product/1265/104001#42dd87d2-580f-46cf-a953-639a787d1eda">回调签名示例</a>。</p>
     */
    public $Seed;

    /**
     * @var string <p>接收审核信息回调地址。如果设置了该字段，在审核过程中发现违规音频片段和画面截帧结果将发送至该接口。更多详情请参阅<a href="https://cloud.tencent.com/document/product/1265/104001">回调配置说明</a>。</p>
     */
    public $CallbackUrl;

    /**
     * @var integer <p>审核排队优先级。当您有多个视频审核任务排队时，可以根据这个参数控制排队优先级。用于处理插队等逻辑。默认该参数为0</p>
     */
    public $Priority;

    /**
     * @var User <p>该字段表示待检测对象对应的用户相关信息，若填入则可甄别相应违规风险用户</p>
     */
    public $User;

    /**
     * @var string <p>业务自定义Tag</p>
     */
    public $BizTag;

    /**
     * @param string $BizType <p>该字段表示特定审核策略的编号，用于接口调度。需要提前在<a href="https://console.cloud.tencent.com/cms/clouds/manage">内容安全控制台</a>中创建策略后获取该Biztype字段，传入该字段，会根据业务场景在审核时调用相应的审核策略。 备注：Biztype仅为数字、字母与下划线的组合，长度为3-32个字符；不同Biztype关联不同的业务场景与识别能力策略，调用前请确认正确的Biztype。</p>
     * @param string $Type <p>任务类型：可选VIDEO（点播视频），LIVE_VIDEO（直播视频），VIDEO_AIGC（AI生成检测）</p>
     * @param array $Tasks <p>输入的任务信息，最多可以同时创建10个任务</p>
     * @param string $Seed <p>可选参数，该字段表示回调签名的key信息，用于保证数据的安全性。 签名方法为在返回的HTTP头部添加 X-Signature 的字段，值为： seed + body 的 SHA256 编码和Hex字符串，在收到回调数据后，可以根据返回的body，用 <strong>sha256(seed + body)</strong>, 计算出 <code>X-Signature</code> 进行验证。<br>具体使用实例可参考 <a href="https://cloud.tencent.com/document/product/1265/104001#42dd87d2-580f-46cf-a953-639a787d1eda">回调签名示例</a>。</p>
     * @param string $CallbackUrl <p>接收审核信息回调地址。如果设置了该字段，在审核过程中发现违规音频片段和画面截帧结果将发送至该接口。更多详情请参阅<a href="https://cloud.tencent.com/document/product/1265/104001">回调配置说明</a>。</p>
     * @param integer $Priority <p>审核排队优先级。当您有多个视频审核任务排队时，可以根据这个参数控制排队优先级。用于处理插队等逻辑。默认该参数为0</p>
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
        if (array_key_exists("BizType",$param) and $param["BizType"] !== null) {
            $this->BizType = $param["BizType"];
        }

        if (array_key_exists("Type",$param) and $param["Type"] !== null) {
            $this->Type = $param["Type"];
        }

        if (array_key_exists("Tasks",$param) and $param["Tasks"] !== null) {
            $this->Tasks = [];
            foreach ($param["Tasks"] as $key => $value){
                $obj = new TaskInput();
                $obj->deserialize($value);
                array_push($this->Tasks, $obj);
            }
        }

        if (array_key_exists("Seed",$param) and $param["Seed"] !== null) {
            $this->Seed = $param["Seed"];
        }

        if (array_key_exists("CallbackUrl",$param) and $param["CallbackUrl"] !== null) {
            $this->CallbackUrl = $param["CallbackUrl"];
        }

        if (array_key_exists("Priority",$param) and $param["Priority"] !== null) {
            $this->Priority = $param["Priority"];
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
