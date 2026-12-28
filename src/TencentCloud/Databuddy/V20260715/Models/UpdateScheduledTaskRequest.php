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
 * UpdateScheduledTask请求参数结构体
 *
 * @method string getWorkspaceId() 获取<p>工作空间 ID</p>
 * @method void setWorkspaceId(string $WorkspaceId) 设置<p>工作空间 ID</p>
 * @method string getScheduledTaskId() 获取<p>定时任务唯一标识</p>
 * @method void setScheduledTaskId(string $ScheduledTaskId) 设置<p>定时任务唯一标识</p>
 * @method array getFiles() 获取<p>本次编辑新上传的文件列表，在 Prompt 中通过占位符 [file:FileId/Name] 引用；只需传本次新增的文件，历史文件已在沙箱中无需重传。</p>
 * @method void setFiles(array $Files) 设置<p>本次编辑新上传的文件列表，在 Prompt 中通过占位符 [file:FileId/Name] 引用；只需传本次新增的文件，历史文件已在沙箱中无需重传。</p>
 * @method string getTimezone() 获取<p>标准时区</p>
 * @method void setTimezone(string $Timezone) 设置<p>标准时区</p>
 * @method boolean getAlarmEnabled() 获取<p>失败告警开关</p>
 * @method void setAlarmEnabled(boolean $AlarmEnabled) 设置<p>失败告警开关</p>
 * @method string getAlarmChannels() 获取<p>告警渠道</p>
 * @method void setAlarmChannels(string $AlarmChannels) 设置<p>告警渠道</p>
 * @method array getPrompts() 获取<p>结构化提示词块（PATCH：非空数组=块模式全量替换并按块引用重算附件；空/未传=不更新；与 Prompt 互斥）</p>
 * @method void setPrompts(array $Prompts) 设置<p>结构化提示词块（PATCH：非空数组=块模式全量替换并按块引用重算附件；空/未传=不更新；与 Prompt 互斥）</p>
 * @method string getAnalysisSpaceId() 获取<p>分析空间 ID（不传=保持原值；传空串=解除绑定，数据分析任务解除后执行时默认使用隐藏智能体；非空=改为该分析空间，须为当前工作空间下存在的分析空间）</p>
 * @method void setAnalysisSpaceId(string $AnalysisSpaceId) 设置<p>分析空间 ID（不传=保持原值；传空串=解除绑定，数据分析任务解除后执行时默认使用隐藏智能体；非空=改为该分析空间，须为当前工作空间下存在的分析空间）</p>
 * @method string getTimeZone() 获取<p>调度时区（IANA，如 Asia/Shanghai）。不传保持原值，空串恢复部署地域默认时区；与 Timezone 同传时必须同值。</p>
 * @method void setTimeZone(string $TimeZone) 设置<p>调度时区（IANA，如 Asia/Shanghai）。不传保持原值，空串恢复部署地域默认时区；与 Timezone 同传时必须同值。</p>
 * @method string getTags() 获取<p>任务标签（英文逗号分隔，最多 256 字符，不含控制字符；不传保留，空串清空，非空覆盖）。</p>
 * @method void setTags(string $Tags) 设置<p>任务标签（英文逗号分隔，最多 256 字符，不含控制字符；不传保留，空串清空，非空覆盖）。</p>
 */
class UpdateScheduledTaskRequest extends AbstractModel
{
    /**
     * @var string <p>工作空间 ID</p>
     */
    public $WorkspaceId;

    /**
     * @var string <p>定时任务唯一标识</p>
     */
    public $ScheduledTaskId;

    /**
     * @var array <p>本次编辑新上传的文件列表，在 Prompt 中通过占位符 [file:FileId/Name] 引用；只需传本次新增的文件，历史文件已在沙箱中无需重传。</p>
     */
    public $Files;

    /**
     * @var string <p>标准时区</p>
     * @deprecated
     */
    public $Timezone;

    /**
     * @var boolean <p>失败告警开关</p>
     */
    public $AlarmEnabled;

    /**
     * @var string <p>告警渠道</p>
     */
    public $AlarmChannels;

    /**
     * @var array <p>结构化提示词块（PATCH：非空数组=块模式全量替换并按块引用重算附件；空/未传=不更新；与 Prompt 互斥）</p>
     */
    public $Prompts;

    /**
     * @var string <p>分析空间 ID（不传=保持原值；传空串=解除绑定，数据分析任务解除后执行时默认使用隐藏智能体；非空=改为该分析空间，须为当前工作空间下存在的分析空间）</p>
     */
    public $AnalysisSpaceId;

    /**
     * @var string <p>调度时区（IANA，如 Asia/Shanghai）。不传保持原值，空串恢复部署地域默认时区；与 Timezone 同传时必须同值。</p>
     */
    public $TimeZone;

    /**
     * @var string <p>任务标签（英文逗号分隔，最多 256 字符，不含控制字符；不传保留，空串清空，非空覆盖）。</p>
     */
    public $Tags;

    /**
     * @param string $WorkspaceId <p>工作空间 ID</p>
     * @param string $ScheduledTaskId <p>定时任务唯一标识</p>
     * @param array $Files <p>本次编辑新上传的文件列表，在 Prompt 中通过占位符 [file:FileId/Name] 引用；只需传本次新增的文件，历史文件已在沙箱中无需重传。</p>
     * @param string $Timezone <p>标准时区</p>
     * @param boolean $AlarmEnabled <p>失败告警开关</p>
     * @param string $AlarmChannels <p>告警渠道</p>
     * @param array $Prompts <p>结构化提示词块（PATCH：非空数组=块模式全量替换并按块引用重算附件；空/未传=不更新；与 Prompt 互斥）</p>
     * @param string $AnalysisSpaceId <p>分析空间 ID（不传=保持原值；传空串=解除绑定，数据分析任务解除后执行时默认使用隐藏智能体；非空=改为该分析空间，须为当前工作空间下存在的分析空间）</p>
     * @param string $TimeZone <p>调度时区（IANA，如 Asia/Shanghai）。不传保持原值，空串恢复部署地域默认时区；与 Timezone 同传时必须同值。</p>
     * @param string $Tags <p>任务标签（英文逗号分隔，最多 256 字符，不含控制字符；不传保留，空串清空，非空覆盖）。</p>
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
        if (array_key_exists("WorkspaceId",$param) and $param["WorkspaceId"] !== null) {
            $this->WorkspaceId = $param["WorkspaceId"];
        }

        if (array_key_exists("ScheduledTaskId",$param) and $param["ScheduledTaskId"] !== null) {
            $this->ScheduledTaskId = $param["ScheduledTaskId"];
        }

        if (array_key_exists("Files",$param) and $param["Files"] !== null) {
            $this->Files = [];
            foreach ($param["Files"] as $key => $value){
                $obj = new ScheduledTaskFile();
                $obj->deserialize($value);
                array_push($this->Files, $obj);
            }
        }

        if (array_key_exists("Timezone",$param) and $param["Timezone"] !== null) {
            $this->Timezone = $param["Timezone"];
        }

        if (array_key_exists("AlarmEnabled",$param) and $param["AlarmEnabled"] !== null) {
            $this->AlarmEnabled = $param["AlarmEnabled"];
        }

        if (array_key_exists("AlarmChannels",$param) and $param["AlarmChannels"] !== null) {
            $this->AlarmChannels = $param["AlarmChannels"];
        }

        if (array_key_exists("Prompts",$param) and $param["Prompts"] !== null) {
            $this->Prompts = [];
            foreach ($param["Prompts"] as $key => $value){
                $obj = new ScheduledTaskPromptBlock();
                $obj->deserialize($value);
                array_push($this->Prompts, $obj);
            }
        }

        if (array_key_exists("AnalysisSpaceId",$param) and $param["AnalysisSpaceId"] !== null) {
            $this->AnalysisSpaceId = $param["AnalysisSpaceId"];
        }

        if (array_key_exists("TimeZone",$param) and $param["TimeZone"] !== null) {
            $this->TimeZone = $param["TimeZone"];
        }

        if (array_key_exists("Tags",$param) and $param["Tags"] !== null) {
            $this->Tags = $param["Tags"];
        }
    }
}
