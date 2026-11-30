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
namespace TencentCloud\Mps\V20190612\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 绑定到 COS 的输入规则。
 *
 * @method string getBucket() 获取<p>工作流绑定的 COS Bucket 名，如 TopRankVideo-125xxx88。</p>
 * @method void setBucket(string $Bucket) 设置<p>工作流绑定的 COS Bucket 名，如 TopRankVideo-125xxx88。</p>
 * @method string getRegion() 获取<p>工作流绑定的 COS Bucket 所属园区，如 aap-chongqing。</p>
 * @method void setRegion(string $Region) 设置<p>工作流绑定的 COS Bucket 所属园区，如 aap-chongqing。</p>
 * @method string getDir() 获取<p>工作流绑定的输入路径目录，必须为绝对路径，即以 <code>/</code> 开头和结尾。如<code>/movie/201907/</code>，不填代表根目录<code>/</code>。</p>
 * @method void setDir(string $Dir) 设置<p>工作流绑定的输入路径目录，必须为绝对路径，即以 <code>/</code> 开头和结尾。如<code>/movie/201907/</code>，不填代表根目录<code>/</code>。</p>
 * @method array getFormats() 获取<p>支持的所有格式如下：</p><ul><li><p>视频文件扩展名，支持以下选择，共15种：<br><code>.mp4</code>、<code>.avi</code>、<code>.mov</code>、<code>.wmv</code>、<code>.flv</code>、<code>.mkv</code>、<code>.mpg</code>、<code>.mpeg</code>、<code>.rm</code>、<code>.rmvb</code>、<code>.asf</code>、<code>.3gp</code>、<code>.webm</code>、<code>.ts</code>、<code>.m4v</code></p></li><li><p>音频文件扩展名，支持以下选择，共7种：<br><code>.mp3</code>、<code>.wav</code>、<code>.aac</code>、<code>.flac</code>、<code>.ogg</code>、<code>.m4a</code>、<code>.amr</code></p></li><li><p>字幕文件扩展名，支持以下选择，共2种：<br><code>.vtt</code>、<code>.srt</code></p></li><li><p><code>*</code>：支持任意文件格式</p></li><li><p>不传或者传空列表：支持系统预设文件格式（视频：<code>.mp4</code>、<code>.ts</code>、<code>.flv</code>、<code>.wmv</code>、<code>.asf</code>、<code>.rm</code>、<code>.rmvb</code>、<code>.mpg</code>、<code>.mpeg</code>、<code>.3gp</code>、<code>.mov</code>、<code>.webm</code>、<code>.mkv</code>、<code>.avi</code>、<code>.m4v</code>，音频：<code>.mp3</code>、<code>.m4a</code>、<code>.flac</code>、<code>.ogg</code>、<code>.wav</code>、<code>.amr</code>、<code>.aac</code>，字幕：<code>.vtt</code>、<code>.srt</code>）</p></li></ul><p><strong>注意</strong>：</p><ol><li>如果传入的格式列表中有<code>*</code>则表示为支持任意文件格式。</li><li>扩展名传入时带不带<code>.</code>都可以，比如 <code>.mp4</code> 或 <code>mp4</code> 均支持。</li><li>自定义文件扩展名需满足数字、字母字符，长度在[1,64]范围内。</li></ol>
 * @method void setFormats(array $Formats) 设置<p>支持的所有格式如下：</p><ul><li><p>视频文件扩展名，支持以下选择，共15种：<br><code>.mp4</code>、<code>.avi</code>、<code>.mov</code>、<code>.wmv</code>、<code>.flv</code>、<code>.mkv</code>、<code>.mpg</code>、<code>.mpeg</code>、<code>.rm</code>、<code>.rmvb</code>、<code>.asf</code>、<code>.3gp</code>、<code>.webm</code>、<code>.ts</code>、<code>.m4v</code></p></li><li><p>音频文件扩展名，支持以下选择，共7种：<br><code>.mp3</code>、<code>.wav</code>、<code>.aac</code>、<code>.flac</code>、<code>.ogg</code>、<code>.m4a</code>、<code>.amr</code></p></li><li><p>字幕文件扩展名，支持以下选择，共2种：<br><code>.vtt</code>、<code>.srt</code></p></li><li><p><code>*</code>：支持任意文件格式</p></li><li><p>不传或者传空列表：支持系统预设文件格式（视频：<code>.mp4</code>、<code>.ts</code>、<code>.flv</code>、<code>.wmv</code>、<code>.asf</code>、<code>.rm</code>、<code>.rmvb</code>、<code>.mpg</code>、<code>.mpeg</code>、<code>.3gp</code>、<code>.mov</code>、<code>.webm</code>、<code>.mkv</code>、<code>.avi</code>、<code>.m4v</code>，音频：<code>.mp3</code>、<code>.m4a</code>、<code>.flac</code>、<code>.ogg</code>、<code>.wav</code>、<code>.amr</code>、<code>.aac</code>，字幕：<code>.vtt</code>、<code>.srt</code>）</p></li></ul><p><strong>注意</strong>：</p><ol><li>如果传入的格式列表中有<code>*</code>则表示为支持任意文件格式。</li><li>扩展名传入时带不带<code>.</code>都可以，比如 <code>.mp4</code> 或 <code>mp4</code> 均支持。</li><li>自定义文件扩展名需满足数字、字母字符，长度在[1,64]范围内。</li></ol>
 */
class CosFileUploadTrigger extends AbstractModel
{
    /**
     * @var string <p>工作流绑定的 COS Bucket 名，如 TopRankVideo-125xxx88。</p>
     */
    public $Bucket;

    /**
     * @var string <p>工作流绑定的 COS Bucket 所属园区，如 aap-chongqing。</p>
     */
    public $Region;

    /**
     * @var string <p>工作流绑定的输入路径目录，必须为绝对路径，即以 <code>/</code> 开头和结尾。如<code>/movie/201907/</code>，不填代表根目录<code>/</code>。</p>
     */
    public $Dir;

    /**
     * @var array <p>支持的所有格式如下：</p><ul><li><p>视频文件扩展名，支持以下选择，共15种：<br><code>.mp4</code>、<code>.avi</code>、<code>.mov</code>、<code>.wmv</code>、<code>.flv</code>、<code>.mkv</code>、<code>.mpg</code>、<code>.mpeg</code>、<code>.rm</code>、<code>.rmvb</code>、<code>.asf</code>、<code>.3gp</code>、<code>.webm</code>、<code>.ts</code>、<code>.m4v</code></p></li><li><p>音频文件扩展名，支持以下选择，共7种：<br><code>.mp3</code>、<code>.wav</code>、<code>.aac</code>、<code>.flac</code>、<code>.ogg</code>、<code>.m4a</code>、<code>.amr</code></p></li><li><p>字幕文件扩展名，支持以下选择，共2种：<br><code>.vtt</code>、<code>.srt</code></p></li><li><p><code>*</code>：支持任意文件格式</p></li><li><p>不传或者传空列表：支持系统预设文件格式（视频：<code>.mp4</code>、<code>.ts</code>、<code>.flv</code>、<code>.wmv</code>、<code>.asf</code>、<code>.rm</code>、<code>.rmvb</code>、<code>.mpg</code>、<code>.mpeg</code>、<code>.3gp</code>、<code>.mov</code>、<code>.webm</code>、<code>.mkv</code>、<code>.avi</code>、<code>.m4v</code>，音频：<code>.mp3</code>、<code>.m4a</code>、<code>.flac</code>、<code>.ogg</code>、<code>.wav</code>、<code>.amr</code>、<code>.aac</code>，字幕：<code>.vtt</code>、<code>.srt</code>）</p></li></ul><p><strong>注意</strong>：</p><ol><li>如果传入的格式列表中有<code>*</code>则表示为支持任意文件格式。</li><li>扩展名传入时带不带<code>.</code>都可以，比如 <code>.mp4</code> 或 <code>mp4</code> 均支持。</li><li>自定义文件扩展名需满足数字、字母字符，长度在[1,64]范围内。</li></ol>
     */
    public $Formats;

    /**
     * @param string $Bucket <p>工作流绑定的 COS Bucket 名，如 TopRankVideo-125xxx88。</p>
     * @param string $Region <p>工作流绑定的 COS Bucket 所属园区，如 aap-chongqing。</p>
     * @param string $Dir <p>工作流绑定的输入路径目录，必须为绝对路径，即以 <code>/</code> 开头和结尾。如<code>/movie/201907/</code>，不填代表根目录<code>/</code>。</p>
     * @param array $Formats <p>支持的所有格式如下：</p><ul><li><p>视频文件扩展名，支持以下选择，共15种：<br><code>.mp4</code>、<code>.avi</code>、<code>.mov</code>、<code>.wmv</code>、<code>.flv</code>、<code>.mkv</code>、<code>.mpg</code>、<code>.mpeg</code>、<code>.rm</code>、<code>.rmvb</code>、<code>.asf</code>、<code>.3gp</code>、<code>.webm</code>、<code>.ts</code>、<code>.m4v</code></p></li><li><p>音频文件扩展名，支持以下选择，共7种：<br><code>.mp3</code>、<code>.wav</code>、<code>.aac</code>、<code>.flac</code>、<code>.ogg</code>、<code>.m4a</code>、<code>.amr</code></p></li><li><p>字幕文件扩展名，支持以下选择，共2种：<br><code>.vtt</code>、<code>.srt</code></p></li><li><p><code>*</code>：支持任意文件格式</p></li><li><p>不传或者传空列表：支持系统预设文件格式（视频：<code>.mp4</code>、<code>.ts</code>、<code>.flv</code>、<code>.wmv</code>、<code>.asf</code>、<code>.rm</code>、<code>.rmvb</code>、<code>.mpg</code>、<code>.mpeg</code>、<code>.3gp</code>、<code>.mov</code>、<code>.webm</code>、<code>.mkv</code>、<code>.avi</code>、<code>.m4v</code>，音频：<code>.mp3</code>、<code>.m4a</code>、<code>.flac</code>、<code>.ogg</code>、<code>.wav</code>、<code>.amr</code>、<code>.aac</code>，字幕：<code>.vtt</code>、<code>.srt</code>）</p></li></ul><p><strong>注意</strong>：</p><ol><li>如果传入的格式列表中有<code>*</code>则表示为支持任意文件格式。</li><li>扩展名传入时带不带<code>.</code>都可以，比如 <code>.mp4</code> 或 <code>mp4</code> 均支持。</li><li>自定义文件扩展名需满足数字、字母字符，长度在[1,64]范围内。</li></ol>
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
        if (array_key_exists("Bucket",$param) and $param["Bucket"] !== null) {
            $this->Bucket = $param["Bucket"];
        }

        if (array_key_exists("Region",$param) and $param["Region"] !== null) {
            $this->Region = $param["Region"];
        }

        if (array_key_exists("Dir",$param) and $param["Dir"] !== null) {
            $this->Dir = $param["Dir"];
        }

        if (array_key_exists("Formats",$param) and $param["Formats"] !== null) {
            $this->Formats = $param["Formats"];
        }
    }
}
