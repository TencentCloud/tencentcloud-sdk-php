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
 * CreateScheduledTask请求参数结构体
 *
 * @method string getWorkspaceId() 获取<p>工作空间 ID（通过listWorkSpaces接口获取）</p>
 * @method void setWorkspaceId(string $WorkspaceId) 设置<p>工作空间 ID（通过listWorkSpaces接口获取）</p>
 * @method string getName() 获取<p>任务名称，最大 256 字符</p>
 * @method void setName(string $Name) 设置<p>任务名称，最大 256 字符</p>
 * @method string getSchedule() 获取<p>六段 cron 表达式</p>
 * @method void setSchedule(string $Schedule) 设置<p>六段 cron 表达式</p>
 * @method integer getSessionType() 获取<p>会话类型：1=数据分析，2=数据工程</p>
 * @method void setSessionType(integer $SessionType) 设置<p>会话类型：1=数据分析，2=数据工程</p>
 * @method integer getScheduleType() 获取<p>调度类型：1=每天，2=间隔，3=单次</p>
 * @method void setScheduleType(integer $ScheduleType) 设置<p>调度类型：1=每天，2=间隔，3=单次</p>
 * @method string getPrompt() 获取<p>任务提示词（与 Prompts 二选一——结构化块模式下可不传本字段）</p><p>任务提示词</p>
 * @method void setPrompt(string $Prompt) 设置<p>任务提示词（与 Prompts 二选一——结构化块模式下可不传本字段）</p><p>任务提示词</p>
 * @method string getAnalysisSpaceId() 获取<p>分析空间 ID（可选，含数据分析任务；通过 listAnalysisSpaces 接口获取）。不传时，执行前由后端默认创建隐藏智能体；传了则必须是当前工作空间下存在的分析空间</p>
 * @method void setAnalysisSpaceId(string $AnalysisSpaceId) 设置<p>分析空间 ID（可选，含数据分析任务；通过 listAnalysisSpaces 接口获取）。不传时，执行前由后端默认创建隐藏智能体；传了则必须是当前工作空间下存在的分析空间</p>
 * @method string getSkillIds() 获取<p>技能 ID 列表（通过listCustomSkills接口获取）</p>
 * @method void setSkillIds(string $SkillIds) 设置<p>技能 ID 列表（通过listCustomSkills接口获取）</p>
 * @method string getModelId() 获取<p>模型 ID（通过listAIModels接口获取）</p>
 * @method void setModelId(string $ModelId) 设置<p>模型 ID（通过listAIModels接口获取）</p>
 * @method string getStartTime() 获取<p>上海时区本地零点的毫秒时间戳字符串；0 表示不传</p>
 * @method void setStartTime(string $StartTime) 设置<p>上海时区本地零点的毫秒时间戳字符串；0 表示不传</p>
 * @method string getEndTime() 获取<p>上海时区本地零点的毫秒时间戳字符串；0 表示不传</p>
 * @method void setEndTime(string $EndTime) 设置<p>上海时区本地零点的毫秒时间戳字符串；0 表示不传</p>
 * @method string getMCPIds() 获取<p>mcpid列表（mcpconnectionid），通过listMcpConnectors接口获取</p>
 * @method void setMCPIds(string $MCPIds) 设置<p>mcpid列表（mcpconnectionid），通过listMcpConnectors接口获取</p>
 * @method array getFiles() 获取<p>本次新上传的文件列表，在 Prompt 中通过占位符 [file:FileId/Name] 引用；创建时一次性写入任务沙箱 /root/uploads/{FileId}/{Name}，不落库。</p>
 * @method void setFiles(array $Files) 设置<p>本次新上传的文件列表，在 Prompt 中通过占位符 [file:FileId/Name] 引用；创建时一次性写入任务沙箱 /root/uploads/{FileId}/{Name}，不落库。</p>
 * @method string getTimezone() 获取<p>标准时区，如 <code>Asia/Shanghai</code></p>
 * @method void setTimezone(string $Timezone) 设置<p>标准时区，如 <code>Asia/Shanghai</code></p>
 * @method boolean getAlarmEnabled() 获取<p>是否开启失败告警</p>
 * @method void setAlarmEnabled(boolean $AlarmEnabled) 设置<p>是否开启失败告警</p>
 * @method string getAlarmChannels() 获取<p>告警渠道</p><p>参数格式：<code>AlarmEnabled=true</code> 时必填且必须是合法 JSON 数组（元素含 <code>notificationId</code>），≤512 字符</p>
 * @method void setAlarmChannels(string $AlarmChannels) 设置<p>告警渠道</p><p>参数格式：<code>AlarmEnabled=true</code> 时必填且必须是合法 JSON 数组（元素含 <code>notificationId</code>），≤512 字符</p>
 * @method array getPrompts() 获取<p>结构化提示词块（与 ChatDataClaw prompt[] 对齐；与 Prompt 互斥，同传报错；文件类块的临时 URL 不可持久化，按 Name 与 Files 匹配转稳定引用）</p>
 * @method void setPrompts(array $Prompts) 设置<p>结构化提示词块（与 ChatDataClaw prompt[] 对齐；与 Prompt 互斥，同传报错；文件类块的临时 URL 不可持久化，按 Name 与 Files 匹配转稳定引用）</p>
 * @method string getTags() 获取<p>模板 Tags，英文逗号分隔，整体最多 256 字符；不传表示无标签。</p>
 * @method void setTags(string $Tags) 设置<p>模板 Tags，英文逗号分隔，整体最多 256 字符；不传表示无标签。</p>
 * @method string getTimeZone() 获取<p>调度时区（IANA，如 Asia/Shanghai）。不传时使用部署地域默认时区；与 Timezone 同传时必须同值。</p>
 * @method void setTimeZone(string $TimeZone) 设置<p>调度时区（IANA，如 Asia/Shanghai）。不传时使用部署地域默认时区；与 Timezone 同传时必须同值。</p>
 */
class CreateScheduledTaskRequest extends AbstractModel
{
    /**
     * @var string <p>工作空间 ID（通过listWorkSpaces接口获取）</p>
     */
    public $WorkspaceId;

    /**
     * @var string <p>任务名称，最大 256 字符</p>
     */
    public $Name;

    /**
     * @var string <p>六段 cron 表达式</p>
     */
    public $Schedule;

    /**
     * @var integer <p>会话类型：1=数据分析，2=数据工程</p>
     */
    public $SessionType;

    /**
     * @var integer <p>调度类型：1=每天，2=间隔，3=单次</p>
     */
    public $ScheduleType;

    /**
     * @var string <p>任务提示词（与 Prompts 二选一——结构化块模式下可不传本字段）</p><p>任务提示词</p>
     */
    public $Prompt;

    /**
     * @var string <p>分析空间 ID（可选，含数据分析任务；通过 listAnalysisSpaces 接口获取）。不传时，执行前由后端默认创建隐藏智能体；传了则必须是当前工作空间下存在的分析空间</p>
     */
    public $AnalysisSpaceId;

    /**
     * @var string <p>技能 ID 列表（通过listCustomSkills接口获取）</p>
     */
    public $SkillIds;

    /**
     * @var string <p>模型 ID（通过listAIModels接口获取）</p>
     */
    public $ModelId;

    /**
     * @var string <p>上海时区本地零点的毫秒时间戳字符串；0 表示不传</p>
     */
    public $StartTime;

    /**
     * @var string <p>上海时区本地零点的毫秒时间戳字符串；0 表示不传</p>
     */
    public $EndTime;

    /**
     * @var string <p>mcpid列表（mcpconnectionid），通过listMcpConnectors接口获取</p>
     */
    public $MCPIds;

    /**
     * @var array <p>本次新上传的文件列表，在 Prompt 中通过占位符 [file:FileId/Name] 引用；创建时一次性写入任务沙箱 /root/uploads/{FileId}/{Name}，不落库。</p>
     */
    public $Files;

    /**
     * @var string <p>标准时区，如 <code>Asia/Shanghai</code></p>
     * @deprecated
     */
    public $Timezone;

    /**
     * @var boolean <p>是否开启失败告警</p>
     */
    public $AlarmEnabled;

    /**
     * @var string <p>告警渠道</p><p>参数格式：<code>AlarmEnabled=true</code> 时必填且必须是合法 JSON 数组（元素含 <code>notificationId</code>），≤512 字符</p>
     */
    public $AlarmChannels;

    /**
     * @var array <p>结构化提示词块（与 ChatDataClaw prompt[] 对齐；与 Prompt 互斥，同传报错；文件类块的临时 URL 不可持久化，按 Name 与 Files 匹配转稳定引用）</p>
     */
    public $Prompts;

    /**
     * @var string <p>模板 Tags，英文逗号分隔，整体最多 256 字符；不传表示无标签。</p>
     */
    public $Tags;

    /**
     * @var string <p>调度时区（IANA，如 Asia/Shanghai）。不传时使用部署地域默认时区；与 Timezone 同传时必须同值。</p>
     */
    public $TimeZone;

    /**
     * @param string $WorkspaceId <p>工作空间 ID（通过listWorkSpaces接口获取）</p>
     * @param string $Name <p>任务名称，最大 256 字符</p>
     * @param string $Schedule <p>六段 cron 表达式</p>
     * @param integer $SessionType <p>会话类型：1=数据分析，2=数据工程</p>
     * @param integer $ScheduleType <p>调度类型：1=每天，2=间隔，3=单次</p>
     * @param string $Prompt <p>任务提示词（与 Prompts 二选一——结构化块模式下可不传本字段）</p><p>任务提示词</p>
     * @param string $AnalysisSpaceId <p>分析空间 ID（可选，含数据分析任务；通过 listAnalysisSpaces 接口获取）。不传时，执行前由后端默认创建隐藏智能体；传了则必须是当前工作空间下存在的分析空间</p>
     * @param string $SkillIds <p>技能 ID 列表（通过listCustomSkills接口获取）</p>
     * @param string $ModelId <p>模型 ID（通过listAIModels接口获取）</p>
     * @param string $StartTime <p>上海时区本地零点的毫秒时间戳字符串；0 表示不传</p>
     * @param string $EndTime <p>上海时区本地零点的毫秒时间戳字符串；0 表示不传</p>
     * @param string $MCPIds <p>mcpid列表（mcpconnectionid），通过listMcpConnectors接口获取</p>
     * @param array $Files <p>本次新上传的文件列表，在 Prompt 中通过占位符 [file:FileId/Name] 引用；创建时一次性写入任务沙箱 /root/uploads/{FileId}/{Name}，不落库。</p>
     * @param string $Timezone <p>标准时区，如 <code>Asia/Shanghai</code></p>
     * @param boolean $AlarmEnabled <p>是否开启失败告警</p>
     * @param string $AlarmChannels <p>告警渠道</p><p>参数格式：<code>AlarmEnabled=true</code> 时必填且必须是合法 JSON 数组（元素含 <code>notificationId</code>），≤512 字符</p>
     * @param array $Prompts <p>结构化提示词块（与 ChatDataClaw prompt[] 对齐；与 Prompt 互斥，同传报错；文件类块的临时 URL 不可持久化，按 Name 与 Files 匹配转稳定引用）</p>
     * @param string $Tags <p>模板 Tags，英文逗号分隔，整体最多 256 字符；不传表示无标签。</p>
     * @param string $TimeZone <p>调度时区（IANA，如 Asia/Shanghai）。不传时使用部署地域默认时区；与 Timezone 同传时必须同值。</p>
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

        if (array_key_exists("Name",$param) and $param["Name"] !== null) {
            $this->Name = $param["Name"];
        }

        if (array_key_exists("Schedule",$param) and $param["Schedule"] !== null) {
            $this->Schedule = $param["Schedule"];
        }

        if (array_key_exists("SessionType",$param) and $param["SessionType"] !== null) {
            $this->SessionType = $param["SessionType"];
        }

        if (array_key_exists("ScheduleType",$param) and $param["ScheduleType"] !== null) {
            $this->ScheduleType = $param["ScheduleType"];
        }

        if (array_key_exists("Prompt",$param) and $param["Prompt"] !== null) {
            $this->Prompt = $param["Prompt"];
        }

        if (array_key_exists("AnalysisSpaceId",$param) and $param["AnalysisSpaceId"] !== null) {
            $this->AnalysisSpaceId = $param["AnalysisSpaceId"];
        }

        if (array_key_exists("SkillIds",$param) and $param["SkillIds"] !== null) {
            $this->SkillIds = $param["SkillIds"];
        }

        if (array_key_exists("ModelId",$param) and $param["ModelId"] !== null) {
            $this->ModelId = $param["ModelId"];
        }

        if (array_key_exists("StartTime",$param) and $param["StartTime"] !== null) {
            $this->StartTime = $param["StartTime"];
        }

        if (array_key_exists("EndTime",$param) and $param["EndTime"] !== null) {
            $this->EndTime = $param["EndTime"];
        }

        if (array_key_exists("MCPIds",$param) and $param["MCPIds"] !== null) {
            $this->MCPIds = $param["MCPIds"];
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

        if (array_key_exists("Tags",$param) and $param["Tags"] !== null) {
            $this->Tags = $param["Tags"];
        }

        if (array_key_exists("TimeZone",$param) and $param["TimeZone"] !== null) {
            $this->TimeZone = $param["TimeZone"];
        }
    }
}
