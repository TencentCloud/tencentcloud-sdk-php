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
namespace TencentCloud\Trtc\V20190722\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 腾讯云智能体开发平台（ADP）对话端专用配置。
详见 https://cloud.tencent.com/document/product/1759/129202 。
 *
 * @method string getAppKey() 获取<p>ADP 应用密钥 AppKey。</p>
 * @method void setAppKey(string $AppKey) 设置<p>ADP 应用密钥 AppKey。</p>
 * @method string getUrl() 获取<p>ADP 对话端请求地址。</p>
 * @method void setUrl(string $Url) 设置<p>ADP 对话端请求地址。</p>
 * @method string getModelName() 获取<p>支持在对话的过程中传入指定模型， 同一个 ConversationId 下传入不同的模型名称可以保持上下文之间的关联。<br>空=跟随应用配置。</p>
 * @method void setModelName(string $ModelName) 设置<p>支持在对话的过程中传入指定模型， 同一个 ConversationId 下传入不同的模型名称可以保持上下文之间的关联。<br>空=跟随应用配置。</p>
 * @method string getSystemRole() 获取<p>角色指令（提示词）, 为空时使用应用配置默认设定，填写时取当前值。</p>
 * @method void setSystemRole(string $SystemRole) 设置<p>角色指令（提示词）, 为空时使用应用配置默认设定，填写时取当前值。</p>
 * @method string getUserId() 获取<p>用户 ID（外部输入，建议唯一，标识当前接入会话的用户，在应用中作为 API 参数 VisitorBizId 的值，可以在应用中被引用）。</p>
 * @method void setUserId(string $UserId) 设置<p>用户 ID（外部输入，建议唯一，标识当前接入会话的用户，在应用中作为 API 参数 VisitorBizId 的值，可以在应用中被引用）。</p>
 * @method string getUserName() 获取<p>用户名（外部输入，在应用中作为 API 参数 VisitorUserAccount 的值，可以在应用中被引用）。</p>
 * @method void setUserName(string $UserName) 设置<p>用户名（外部输入，在应用中作为 API 参数 VisitorUserAccount 的值，可以在应用中被引用）。</p>
 * @method string getConversationId() 获取<p>会话 ID，用于标识一个会话（外部系统提供，建议不同的用户端会话传入不同的ConversationId，否则同一个应用下的不同用户的消息记录会串掉）。</p>
 * @method void setConversationId(string $ConversationId) 设置<p>会话 ID，用于标识一个会话（外部系统提供，建议不同的用户端会话传入不同的ConversationId，否则同一个应用下的不同用户的消息记录会串掉）。</p>
 * @method string getSearchNetwork() 获取<p>是否开启联网搜索。<br>取值范围：<br>空字符串：跟随应用配置<br>enable：打开联网搜索<br>disable：关闭联网搜索</p>
 * @method void setSearchNetwork(string $SearchNetwork) 设置<p>是否开启联网搜索。<br>取值范围：<br>空字符串：跟随应用配置<br>enable：打开联网搜索<br>disable：关闭联网搜索</p>
 * @method string getWorkflowStatus() 获取<p>是否开启工作流。<br>取值范围：<br>空字符串：跟随应用配置（页面无配置工作流开关的入口，默认是开启）<br>enable：开启工作流<br>disable：关闭工作流</p>
 * @method void setWorkflowStatus(string $WorkflowStatus) 设置<p>是否开启工作流。<br>取值范围：<br>空字符串：跟随应用配置（页面无配置工作流开关的入口，默认是开启）<br>enable：开启工作流<br>disable：关闭工作流</p>
 * @method string getStream() 获取<p>是否开启流式传输。<br>取值范围：<br>空字符串：跟随应用配置<br>enable：流式传输<br>disable：非流式传输</p>
 * @method void setStream(string $Stream) 设置<p>是否开启流式传输。<br>取值范围：<br>空字符串：跟随应用配置<br>enable：流式传输<br>disable：非流式传输</p>
 * @method integer getStreamingThrottle() 获取<p>流式回复频率控制：控制应用回包频率。该值表示应用每积攒多少字符向调用方回包一次，值越小回包越频繁（体验上越流畅，但流量开销也越大）。当不传值或者为 0 时以系统配置为准。<br>业务限制最大值1000，建议最大值100。<br>注意：<br>该设置项也不会加快大模型输出的时间，只是改变了向调用方回包的频率。因此如果设置很大，则会出现很长时间没有回包的现象。</p>
 * @method void setStreamingThrottle(integer $StreamingThrottle) 设置<p>流式回复频率控制：控制应用回包频率。该值表示应用每积攒多少字符向调用方回包一次，值越小回包越频繁（体验上越流畅，但流量开销也越大）。当不传值或者为 0 时以系统配置为准。<br>业务限制最大值1000，建议最大值100。<br>注意：<br>该设置项也不会加快大模型输出的时间，只是改变了向调用方回包的频率。因此如果设置很大，则会出现很长时间没有回包的现象。</p>
 * @method boolean getEnableMultiIntent() 获取<p>是否开启多意图。默认false。</p>
 * @method void setEnableMultiIntent(boolean $EnableMultiIntent) 设置<p>是否开启多意图。默认false。</p>
 * @method array getCustomVariables() 获取<p>自定义变量信息。<br>注意：<br>自定义变量对应的是应用配置中的 API 参数，如果应用配置中的参数名称是 API.xxx，在请求中的格式就是：&quot;xxx&quot;:&quot;value&quot;。</p>
 * @method void setCustomVariables(array $CustomVariables) 设置<p>自定义变量信息。<br>注意：<br>自定义变量对应的是应用配置中的 API 参数，如果应用配置中的参数名称是 API.xxx，在请求中的格式就是：&quot;xxx&quot;:&quot;value&quot;。</p>
 */
class VoiceConversationADPConfig extends AbstractModel
{
    /**
     * @var string <p>ADP 应用密钥 AppKey。</p>
     */
    public $AppKey;

    /**
     * @var string <p>ADP 对话端请求地址。</p>
     */
    public $Url;

    /**
     * @var string <p>支持在对话的过程中传入指定模型， 同一个 ConversationId 下传入不同的模型名称可以保持上下文之间的关联。<br>空=跟随应用配置。</p>
     */
    public $ModelName;

    /**
     * @var string <p>角色指令（提示词）, 为空时使用应用配置默认设定，填写时取当前值。</p>
     */
    public $SystemRole;

    /**
     * @var string <p>用户 ID（外部输入，建议唯一，标识当前接入会话的用户，在应用中作为 API 参数 VisitorBizId 的值，可以在应用中被引用）。</p>
     */
    public $UserId;

    /**
     * @var string <p>用户名（外部输入，在应用中作为 API 参数 VisitorUserAccount 的值，可以在应用中被引用）。</p>
     */
    public $UserName;

    /**
     * @var string <p>会话 ID，用于标识一个会话（外部系统提供，建议不同的用户端会话传入不同的ConversationId，否则同一个应用下的不同用户的消息记录会串掉）。</p>
     */
    public $ConversationId;

    /**
     * @var string <p>是否开启联网搜索。<br>取值范围：<br>空字符串：跟随应用配置<br>enable：打开联网搜索<br>disable：关闭联网搜索</p>
     */
    public $SearchNetwork;

    /**
     * @var string <p>是否开启工作流。<br>取值范围：<br>空字符串：跟随应用配置（页面无配置工作流开关的入口，默认是开启）<br>enable：开启工作流<br>disable：关闭工作流</p>
     */
    public $WorkflowStatus;

    /**
     * @var string <p>是否开启流式传输。<br>取值范围：<br>空字符串：跟随应用配置<br>enable：流式传输<br>disable：非流式传输</p>
     */
    public $Stream;

    /**
     * @var integer <p>流式回复频率控制：控制应用回包频率。该值表示应用每积攒多少字符向调用方回包一次，值越小回包越频繁（体验上越流畅，但流量开销也越大）。当不传值或者为 0 时以系统配置为准。<br>业务限制最大值1000，建议最大值100。<br>注意：<br>该设置项也不会加快大模型输出的时间，只是改变了向调用方回包的频率。因此如果设置很大，则会出现很长时间没有回包的现象。</p>
     */
    public $StreamingThrottle;

    /**
     * @var boolean <p>是否开启多意图。默认false。</p>
     */
    public $EnableMultiIntent;

    /**
     * @var array <p>自定义变量信息。<br>注意：<br>自定义变量对应的是应用配置中的 API 参数，如果应用配置中的参数名称是 API.xxx，在请求中的格式就是：&quot;xxx&quot;:&quot;value&quot;。</p>
     */
    public $CustomVariables;

    /**
     * @param string $AppKey <p>ADP 应用密钥 AppKey。</p>
     * @param string $Url <p>ADP 对话端请求地址。</p>
     * @param string $ModelName <p>支持在对话的过程中传入指定模型， 同一个 ConversationId 下传入不同的模型名称可以保持上下文之间的关联。<br>空=跟随应用配置。</p>
     * @param string $SystemRole <p>角色指令（提示词）, 为空时使用应用配置默认设定，填写时取当前值。</p>
     * @param string $UserId <p>用户 ID（外部输入，建议唯一，标识当前接入会话的用户，在应用中作为 API 参数 VisitorBizId 的值，可以在应用中被引用）。</p>
     * @param string $UserName <p>用户名（外部输入，在应用中作为 API 参数 VisitorUserAccount 的值，可以在应用中被引用）。</p>
     * @param string $ConversationId <p>会话 ID，用于标识一个会话（外部系统提供，建议不同的用户端会话传入不同的ConversationId，否则同一个应用下的不同用户的消息记录会串掉）。</p>
     * @param string $SearchNetwork <p>是否开启联网搜索。<br>取值范围：<br>空字符串：跟随应用配置<br>enable：打开联网搜索<br>disable：关闭联网搜索</p>
     * @param string $WorkflowStatus <p>是否开启工作流。<br>取值范围：<br>空字符串：跟随应用配置（页面无配置工作流开关的入口，默认是开启）<br>enable：开启工作流<br>disable：关闭工作流</p>
     * @param string $Stream <p>是否开启流式传输。<br>取值范围：<br>空字符串：跟随应用配置<br>enable：流式传输<br>disable：非流式传输</p>
     * @param integer $StreamingThrottle <p>流式回复频率控制：控制应用回包频率。该值表示应用每积攒多少字符向调用方回包一次，值越小回包越频繁（体验上越流畅，但流量开销也越大）。当不传值或者为 0 时以系统配置为准。<br>业务限制最大值1000，建议最大值100。<br>注意：<br>该设置项也不会加快大模型输出的时间，只是改变了向调用方回包的频率。因此如果设置很大，则会出现很长时间没有回包的现象。</p>
     * @param boolean $EnableMultiIntent <p>是否开启多意图。默认false。</p>
     * @param array $CustomVariables <p>自定义变量信息。<br>注意：<br>自定义变量对应的是应用配置中的 API 参数，如果应用配置中的参数名称是 API.xxx，在请求中的格式就是：&quot;xxx&quot;:&quot;value&quot;。</p>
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
        if (array_key_exists("AppKey",$param) and $param["AppKey"] !== null) {
            $this->AppKey = $param["AppKey"];
        }

        if (array_key_exists("Url",$param) and $param["Url"] !== null) {
            $this->Url = $param["Url"];
        }

        if (array_key_exists("ModelName",$param) and $param["ModelName"] !== null) {
            $this->ModelName = $param["ModelName"];
        }

        if (array_key_exists("SystemRole",$param) and $param["SystemRole"] !== null) {
            $this->SystemRole = $param["SystemRole"];
        }

        if (array_key_exists("UserId",$param) and $param["UserId"] !== null) {
            $this->UserId = $param["UserId"];
        }

        if (array_key_exists("UserName",$param) and $param["UserName"] !== null) {
            $this->UserName = $param["UserName"];
        }

        if (array_key_exists("ConversationId",$param) and $param["ConversationId"] !== null) {
            $this->ConversationId = $param["ConversationId"];
        }

        if (array_key_exists("SearchNetwork",$param) and $param["SearchNetwork"] !== null) {
            $this->SearchNetwork = $param["SearchNetwork"];
        }

        if (array_key_exists("WorkflowStatus",$param) and $param["WorkflowStatus"] !== null) {
            $this->WorkflowStatus = $param["WorkflowStatus"];
        }

        if (array_key_exists("Stream",$param) and $param["Stream"] !== null) {
            $this->Stream = $param["Stream"];
        }

        if (array_key_exists("StreamingThrottle",$param) and $param["StreamingThrottle"] !== null) {
            $this->StreamingThrottle = $param["StreamingThrottle"];
        }

        if (array_key_exists("EnableMultiIntent",$param) and $param["EnableMultiIntent"] !== null) {
            $this->EnableMultiIntent = $param["EnableMultiIntent"];
        }

        if (array_key_exists("CustomVariables",$param) and $param["CustomVariables"] !== null) {
            $this->CustomVariables = [];
            foreach ($param["CustomVariables"] as $key => $value){
                $obj = new KeyValueItem();
                $obj->deserialize($value);
                array_push($this->CustomVariables, $obj);
            }
        }
    }
}
